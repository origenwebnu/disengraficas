import { redirect } from "next/navigation";
import { getAdminSession } from "@/lib/auth";
import { AdminLoginForm } from "@/components/admin-login-form";

export const dynamic = "force-dynamic";

export default async function AdminPage() {
  const session = await getAdminSession();
  if (session) redirect("/admin/pedidos");

  return (
    <div className="mx-auto max-w-md px-4 py-16">
      <h1 className="text-2xl font-bold text-neutral-900">Administración</h1>
      <p className="mt-2 text-sm text-neutral-600">
        Gestión de pedidos y catálogo Disengraficas.
      </p>
      <AdminLoginForm />
    </div>
  );
}