import Link from "next/link";
import { prisma } from "@/lib/prisma";
import { ProductCard } from "@/components/product-card";

export const dynamic = "force-dynamic";

type Props = { searchParams: Promise<{ categoria?: string; q?: string }> };

export default async function CatalogoPage({ searchParams }: Props) {
  const sp = await searchParams;
  const categories = await prisma.category.findMany({
    where: { published: true },
    orderBy: { sortOrder: "asc" },
  });

  const category = sp.categoria
    ? categories.find((c) => c.slug === sp.categoria)
    : undefined;

  const products = await prisma.product.findMany({
    where: {
      published: true,
      ...(category
        ? { categories: { some: { categoryId: category.id } } }
        : {}),
      ...(sp.q
        ? {
            OR: [
              { name: { contains: sp.q } },
              { description: { contains: sp.q } },
            ],
          }
        : {}),
    },
    include: {
      images: { orderBy: { sortOrder: "asc" }, take: 1 },
    },
    orderBy: [{ sortOrder: "asc" }, { name: "asc" }],
  });

  return (
    <div className="mx-auto max-w-6xl px-4 py-10">
      <h1 className="text-3xl font-bold text-neutral-900">Catálogo</h1>
      <p className="mt-2 text-neutral-600">
        {category ? category.name : "Todos los productos"}
      </p>

      <div className="mt-8 flex flex-wrap gap-2">
        <Link
          href="/catalogo"
          className={`rounded-full px-4 py-2 text-sm font-medium ${
            !category
              ? "bg-brand-500 text-white"
              : "bg-white border border-brand-200 text-brand-800"
          }`}
        >
          Todos
        </Link>
        {categories.map((c) => (
          <Link
            key={c.id}
            href={`/catalogo?categoria=${c.slug}`}
            className={`rounded-full px-4 py-2 text-sm font-medium ${
              category?.id === c.id
                ? "bg-brand-500 text-white"
                : "bg-white border border-brand-200 text-brand-800"
            }`}
          >
            {c.name}
          </Link>
        ))}
      </div>

      <form className="mt-8 flex max-w-md gap-2" action="/catalogo" method="get">
        {category ? (
          <input type="hidden" name="categoria" value={category.slug} />
        ) : null}
        <input
          name="q"
          defaultValue={sp.q}
          placeholder="Buscar producto…"
          className="flex-1 rounded-lg border border-brand-200 px-3 py-2 text-sm"
        />
        <button
          type="submit"
          className="rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white"
        >
          Buscar
        </button>
      </form>

      <p className="mt-6 text-sm text-neutral-500">
        {products.length} producto(s)
      </p>

      <div className="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        {products.map((p) => (
          <ProductCard
            key={p.id}
            slug={p.slug}
            name={p.name}
            description={p.description}
            imageUrl={p.images[0]?.url}
            price={p.price.toString()}
          />
        ))}
      </div>
    </div>
  );
}