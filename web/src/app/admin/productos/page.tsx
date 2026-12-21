import Link from "next/link";
import { redirect } from "next/navigation";
import { getAdminSession } from "@/lib/auth";
import { prisma } from "@/lib/prisma";

export const dynamic = "force-dynamic";

export default async function AdminProductosPage() {
  const session = await getAdminSession();
  if (!session) redirect("/admin");

  const products = await prisma.product.findMany({
    orderBy: { sortOrder: "asc" },
    include: { categories: { include: { category: true } } },
  });

  return (
    <div className="mx-auto max-w-6xl px-4 py-10">
      <div className="flex flex-wrap items-center justify-between gap-4">
        <h1 className="text-2xl font-bold">Productos ({products.length})</h1>
        <div className="flex gap-3 text-sm">
          <Link href="/admin/pedidos" className="text-brand-600">
            Pedidos
          </Link>
          <Link href="/catalogo" className="text-neutral-600">
            Ver catálogo público
          </Link>
        </div>
      </div>

      <div className="mt-8 overflow-x-auto rounded-xl border bg-white shadow-sm">
        <table className="min-w-full text-left text-sm">
          <thead className="border-b bg-brand-50">
            <tr>
              <th className="px-4 py-3">Nombre</th>
              <th className="px-4 py-3">Categorías</th>
              <th className="px-4 py-3">Precio</th>
              <th className="px-4 py-3">Publicado</th>
            </tr>
          </thead>
          <tbody>
            {products.map((p) => (
              <tr key={p.id} className="border-b">
                <td className="px-4 py-3">
                  <Link
                    href={`/catalogo/${p.slug}`}
                    className="font-medium text-brand-700 hover:underline"
                  >
                    {p.name}
                  </Link>
                </td>
                <td className="px-4 py-3 text-neutral-600">
                  {p.categories.map((c) => c.category.name).join(", ")}
                </td>
                <td className="px-4 py-3">
                  ${Number(p.price).toLocaleString("es-CO")}
                </td>
                <td className="px-4 py-3">{p.published ? "Sí" : "No"}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}