import ResponsiveNavLink from '@/Components/ResponsiveNavLink';

export default function ClientHeader() {
    return (
        <nav className="border-b border-gray-100 bg-white shadow-md flex items-center justify-between px-4 py-2">
            <div className="flex items-center">
                <span className="text-lg font-semibold text-indigo-700">Minha Logo</span>
            </div>
            <div>
                <ResponsiveNavLink
                    method="post"
                    href={route('client.logout')}
                    as="button"
                    className="ml-4"
                >
                    Sair
                </ResponsiveNavLink>
            </div>
        </nav>
    );
}