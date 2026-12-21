import "dotenv/config";
import { copyFile, mkdir } from "node:fs/promises";
import path from "node:path";
import { PrismaClient } from "@prisma/client";
import bcrypt from "bcryptjs";
import {
  loadDumpTables,
  slugify,
  stripHtml,
} from "./sql-dump-parser";

const prisma = new PrismaClient();

const DUMP =
  process.env.LEGACY_SQL_PATH ??
  path.join(process.cwd(), "../legacy/joomla/database/yddgetef_disen2018.sql.gz");
const LEGACY_ROOT =
  process.env.LEGACY_FILES_ROOT ??
  path.join(process.cwd(), "../legacy/joomla/files_extracted");

const P = "cw0xo_";

async function ensurePublicMedia(relativeUrl: string): Promise<string> {
  const clean = relativeUrl.replace(/^\//, "");
  if (!clean.startsWith("images/")) return `/${clean}`;
  const src = path.join(LEGACY_ROOT, clean);
  const dest = path.join(process.cwd(), "public", "catalog", clean);
  await mkdir(path.dirname(dest), { recursive: true });
  try {
    await copyFile(src, dest);
  } catch {
    // missing file on disk — keep URL for manual sync
  }
  return `/catalog/${clean}`;
}

async function main() {
  const tables = await loadDumpTables(DUMP, [
    `${P}virtuemart_categories`,
    `${P}virtuemart_categories_es_es`,
    `${P}virtuemart_products`,
    `${P}virtuemart_products_es_es`,
    `${P}virtuemart_product_prices`,
    `${P}virtuemart_product_categories`,
    `${P}virtuemart_medias`,
    `${P}virtuemart_product_medias`,
  ]);

  const catLang = new Map<number, { name: string; desc: string }>();
  for (const row of tables[`${P}virtuemart_categories_es_es`]) {
    const id = Number(row[0]);
    catLang.set(id, {
      name: stripHtml(row[2] ?? ""),
      desc: stripHtml(row[3] ?? ""),
    });
  }

  const categories: {
    id: number;
    slug: string;
    name: string;
    description: string;
    parentId: number | null;
    sortOrder: number;
    published: boolean;
  }[] = [];

  for (const row of tables[`${P}virtuemart_categories`]) {
    const id = Number(row[0]);
    const lang = catLang.get(id);
    const name = lang?.name || `Categoría ${id}`;
    categories.push({
      id,
      slug: `${slugify(name)}-${id}`,
      name,
      description: lang?.desc ?? "",
      parentId: null,
      sortOrder: Number(row[12] ?? 0) || 0,
      published: row[14] === "1",
    });
  }

  const prices = new Map<number, number>();
  for (const row of tables[`${P}virtuemart_product_prices`]) {
    const productId = Number(row[1]);
    const price = parseFloat(row[4] || "0");
    if (!prices.has(productId)) prices.set(productId, price);
  }

  const medias = new Map<number, string>();
  for (const row of tables[`${P}virtuemart_medias`]) {
    const id = Number(row[0]);
    const fileUrl = row[8] ?? "";
    if (fileUrl) medias.set(id, fileUrl);
  }

  const productMedia = new Map<number, number[]>();
  for (const row of tables[`${P}virtuemart_product_medias`]) {
    const productId = Number(row[1]);
    const mediaId = Number(row[2]);
    if (!productMedia.has(productId)) productMedia.set(productId, []);
    productMedia.get(productId)!.push(mediaId);
  }

  const productCategories = new Map<number, number[]>();
  for (const row of tables[`${P}virtuemart_product_categories`]) {
    const productId = Number(row[1]);
    const categoryId = Number(row[2]);
    if (!productCategories.has(productId)) productCategories.set(productId, []);
    productCategories.get(productId)!.push(categoryId);
  }

  const productLang = new Map<
    number,
    { name: string; desc: string; slug: string }
  >();
  for (const row of tables[`${P}virtuemart_products_es_es`]) {
    const id = Number(row[1]);
    const name = stripHtml(row[2] ?? "") || `Producto ${id}`;
    const desc = stripHtml(row[3] ?? "");
    const metaSlug = stripHtml(row[10] ?? "");
    productLang.set(id, {
      name,
      desc,
      slug: metaSlug ? slugify(metaSlug) : slugify(name),
    });
  }

  const products: {
    id: number;
    legacyVmId: number;
    slug: string;
    sku: string;
    name: string;
    description: string;
    price: number;
    published: boolean;
    sortOrder: number;
    imageUrls: string[];
    categoryIds: number[];
  }[] = [];

  for (const row of tables[`${P}virtuemart_products`]) {
    const id = Number(row[0]);
    const lang = productLang.get(id);
    const name = lang?.name || `Producto ${id}`;
    let slug = lang?.slug || slugify(name);
    const published = row[30] === "1";
    const sortOrder = Number(row[31] || 0);
    const sku = row[3] ?? "";

    const imageUrls: string[] = [];
    for (const mediaId of productMedia.get(id) ?? []) {
      const rel = medias.get(mediaId);
      if (rel) imageUrls.push(await ensurePublicMedia(rel));
    }

    products.push({
      id,
      legacyVmId: id,
      slug: `${slug}-${id}`,
      sku,
      name,
      description: lang?.desc ?? "",
      price: prices.get(id) ?? 0,
      published,
      sortOrder,
      imageUrls,
      categoryIds: productCategories.get(id) ?? [],
    });
  }

  const slugCounts = new Map<string, number>();
  for (const p of products) {
    const n = slugCounts.get(p.slug) ?? 0;
    slugCounts.set(p.slug, n + 1);
    if (n > 0) p.slug = `${p.slug}-${n + 1}`;
  }

  await prisma.orderItem.deleteMany();
  await prisma.order.deleteMany();
  await prisma.productImage.deleteMany();
  await prisma.productCategory.deleteMany();
  await prisma.product.deleteMany();
  await prisma.category.deleteMany();

  for (const c of categories) {
    await prisma.category.create({
      data: {
        id: c.id,
        slug: c.slug,
        name: c.name,
        description: c.description || null,
        parentId: c.parentId,
        sortOrder: c.sortOrder,
        published: c.published,
      },
    });
  }

  for (const p of products) {
    await prisma.product.create({
      data: {
        id: p.id,
        legacyVmId: p.legacyVmId,
        slug: p.slug,
        sku: p.sku || null,
        name: p.name,
        description: p.description || null,
        price: p.price,
        published: p.published,
        sortOrder: p.sortOrder,
        images: {
          create: p.imageUrls.map((url, i) => ({
            url,
            sortOrder: i,
            alt: p.name,
          })),
        },
        categories: {
          create: p.categoryIds.map((categoryId) => ({ categoryId })),
        },
      },
    });
  }

  const adminEmail = process.env.ADMIN_EMAIL ?? "admin@firdoc.app";
  const adminPass = process.env.ADMIN_PASSWORD ?? "Disengraficas2026!";
  const hash = await bcrypt.hash(adminPass, 10);
  await prisma.adminUser.upsert({
    where: { email: adminEmail },
    create: {
      email: adminEmail,
      name: "Administrador",
      passwordHash: hash,
    },
    update: { passwordHash: hash },
  });

  console.log("Import complete:");
  console.log("  categories:", categories.length);
  console.log("  products:", products.length);
  console.log("  orders in legacy dump: 0 (VirtueMart orders table empty)");
  console.log("  admin:", adminEmail);
}

main()
  .catch((e) => {
    console.error(e);
    process.exit(1);
  })
  .finally(() => prisma.$disconnect());