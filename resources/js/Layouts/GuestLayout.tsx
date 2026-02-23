import ApplicationLogo from '@/Components/ApplicationLogo';
import { Link } from '@inertiajs/react';
import { PropsWithChildren } from 'react';

export default function GuestLayout({ children }: PropsWithChildren) {
    return (
        <div className="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-50">
            <div className="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-xl overflow-hidden sm:rounded-2xl border border-gray-100">
                <div className="flex justify-center mb-8">
                    <Link href="/">
                        <div className="flex items-center gap-2">
                            <div className="w-10 h-10 bg-brand rounded-lg flex items-center justify-center text-white font-bold text-xl">
                                OS
                            </div>
                            <span className="text-2xl font-bold tracking-tight text-gray-900">
                                Open<span className="text-brand">Seller</span>
                            </span>
                        </div>
                    </Link>
                </div>

                {children}
            </div>

            <div className="mt-8 text-center text-sm text-gray-500">
                &copy; {new Date().getFullYear()} OpenSeller.ma - Tous droits réservés.
            </div>
        </div>
    );
}
