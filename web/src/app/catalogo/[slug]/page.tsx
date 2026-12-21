import Image from "next/image";
import { notFound } from "next/navigation";
import { prisma } from "@/lib/prisma";
import { OrderRequestForm } from "@/components/order-request-form";

export const dynamic = "force-dynamic";

type Props = { params: Promise<{ slug: string }> };

export default async function ProductPage({ params }: Props) {
  const { slug } = await params;
  const product = await prisma.product.findUnique({
    where: { slug },
    include: {
      images: { orderBy: { sortOrder: "asc" } },
      categories: { include: { category: true } },
    },
  });
  if (!product || !product.published) notFound();

  const price = Number(product.price);

  return (
    <div className="mx-auto max-w-6xl px-4 py-10">
      <div className="grid gap-10 lg:grid-cols-2">
        <div className="space-y-4">
          <div className="relative aspect-square overflow-hidden rounded-2xl border border-brand-100 bg-brand-50">
            {product.images[0] ? (
              <Image
                src={product.images[0].url}
                alt={product.name}
                fill
                className="object-cover"
                priority
                sizes="(max-width: 1024px) 100vw, 50vw"
              />
            ) : null}
          </div>
          {product.images.length > 1 ? (
            <div className="grid grid-cols-4 gap-2">
              {product.images.slice(1, 5).map((img) => (
                <div
                  key={img.id}
                  className="relative aspect-square overflow-hidden rounded-lg border border-brand-100"
                >
                  <Image
                    src={img.url}
                    alt=""
                    fill
                    className="object-cover"
                    sizes="120px"
                  />
                </div>
              ))}
            </div>
          ) : null}
        </div>

        <div>
          <p className="text-sm font-medium text-brand-600">
            {product.categories.map((c) => c.category.name).join(" · ")}
          </p>
          <h1 className="mt-2 text-3xl font-bold text-neutral-900">
            {product.name}
          </h1>
          {product.sku ? (
            <p className="mt-1 text-sm text-neutral-500">SKU: {product.sku}</p>
          ) : null}
          {price > 0 ? (
            <p className="mt-4 text-xl font-semibold text-brand-700">
              ${price.toLocaleString("es-CO")} COP
            </p>
          ) : (
            <p className="mt-4 text-lg font-semibold text-brand-600">
              Precio a cotizar
            </p>
          )}
          {product.description ? (
            <div className="prose prose-neutral mt-6 max-w-none text-neutral-700">
              <p>{product.description}</p>
            </div>
          ) : null}

          <div className="mt-10 rounded-2xl border border-brand-100 bg-brand-50/50 p-6">
            <h2 className="text-lg font-semibold text-neutral-900">
              Solicitar cotización / pedido
            </h2>
            <OrderRequestForm
              productId={product.id}
              productName={product.name}
              unitPrice={price}
            />
          </div>
        </div>
      </div>
    </div>
  );
}