import Image from "next/image";
import Link from "next/link";

type Props = {
  slug: string;
  name: string;
  description?: string | null;
  imageUrl?: string | null;
  price?: number | string;
};

export function ProductCard({ slug, name, description, imageUrl, price }: Props) {
  const priceNum = typeof price === "string" ? parseFloat(price) : price ?? 0;
  return (
    <Link
      href={`/catalogo/${slug}`}
      className="group flex flex-col overflow-hidden rounded-2xl border border-brand-100 bg-white shadow-sm transition hover:border-brand-300 hover:shadow-md"
    >
      <div className="relative aspect-[4/3] bg-brand-50">
        {imageUrl ? (
          <Image
            src={imageUrl}
            alt={name}
            fill
            className="object-cover transition group-hover:scale-[1.02]"
            sizes="(max-width: 768px) 100vw, 33vw"
          />
        ) : (
          <div className="flex h-full items-center justify-center text-brand-400">
            Sin imagen
          </div>
        )}
      </div>
      <div className="flex flex-1 flex-col gap-2 p-4">
        <h3 className="text-lg font-semibold text-neutral-900 group-hover:text-brand-700">
          {name}
        </h3>
        {description ? (
          <p className="line-clamp-2 text-sm text-neutral-600">{description}</p>
        ) : null}
        {priceNum > 0 ? (
          <p className="mt-auto text-sm font-semibold text-brand-600">
            Desde ${priceNum.toLocaleString("es-CO")} COP
          </p>
        ) : (
          <p className="mt-auto text-sm font-medium text-brand-500">Cotizar</p>
        )}
      </div>
    </Link>
  );
}