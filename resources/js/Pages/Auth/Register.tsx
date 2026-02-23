import { useState, FormEventHandler, ChangeEvent } from 'react';
import GuestLayout from '@/Layouts/GuestLayout';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import { Head, Link, useForm } from '@inertiajs/react';
import { CheckCircle2, FileUp, ShieldCheck, MapPin, Smartphone } from 'lucide-react';

interface City {
    id: number;
    name_fr: string;
    name_ar: string;
}

export default function Register({ cities }: { cities: City[] }) {
    const [step, setStep] = useState(1);
    const { data, setData, post, processing, errors, reset } = useForm({
        full_name: '',
        email: '',
        phone: '',
        password: '',
        password_confirmation: '',
        city: '',
        otp: '',
        kyc_document: null as File | null,
    });

    const nextStep = () => setStep(step + 1);
    const prevStep = () => setStep(step - 1);

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route('register'), {
            onFinish: () => reset('password', 'password_confirmation'),
        });
    };

    const steps = [
        { id: 1, name: 'Compte', icon: Smartphone },
        { id: 2, name: 'Profil', icon: MapPin },
        { id: 3, name: 'Vérification', icon: ShieldCheck },
        { id: 4, name: 'KYC', icon: FileUp },
    ];

    return (
        <GuestLayout>
            <Head title="Rejoignez OpenSeller" />

            <div className="mb-10">
                <div className="flex items-center justify-between relative px-2">
                    <div className="absolute left-0 top-1/2 w-full h-0.5 bg-gray-100 -z-10"></div>
                    {steps.map((s) => (
                        <div key={s.id} className="flex flex-col items-center gap-2">
                            <div
                                className={`w-10 h-10 rounded-full flex items-center justify-center border-2 transition-all duration-300 ${
                                    step >= s.id ? 'bg-brand border-brand text-white shadow-lg shadow-green-100' : 'bg-white border-gray-200 text-gray-400'
                                }`}
                            >
                                {step > s.id ? <CheckCircle2 size={20} /> : <s.icon size={18} />}
                            </div>
                            <span className={`text-[10px] font-bold uppercase tracking-wider ${step >= s.id ? 'text-brand' : 'text-gray-400'}`}>
                                {s.name}
                            </span>
                        </div>
                    ))}
                </div>
            </div>

            <form onSubmit={submit}>
                {step === 1 && (
                    <div className="space-y-4 animate-in fade-in slide-in-from-right-4 duration-300">
                        <div className="text-center mb-6">
                            <h1 className="text-2xl font-bold text-gray-900 tracking-tight">Bienvenue !</h1>
                            <p className="text-gray-500">Créez votre identifiant pour commencer.</p>
                        </div>

                        <div className="space-y-4">
                            <div>
                                <InputLabel htmlFor="email" value="Email Professionnel" />
                                <TextInput
                                    id="email"
                                    type="email"
                                    value={data.email}
                                    className="mt-1 block w-full"
                                    onChange={(e) => setData('email', e.target.value)}
                                    required
                                />
                                <InputError message={errors.email} className="mt-2" />
                            </div>

                            <div>
                                <InputLabel htmlFor="phone" value="Téléphone (+212)" />
                                <TextInput
                                    id="phone"
                                    type="text"
                                    value={data.phone}
                                    className="mt-1 block w-full"
                                    placeholder="06XXXXXXXX"
                                    onChange={(e) => setData('phone', e.target.value)}
                                    required
                                />
                                <InputError message={errors.phone} className="mt-2" />
                            </div>

                            <div>
                                <InputLabel htmlFor="password" value="Mot de passe" />
                                <TextInput
                                    id="password"
                                    type="password"
                                    value={data.password}
                                    className="mt-1 block w-full"
                                    onChange={(e) => setData('password', e.target.value)}
                                    required
                                />
                                <InputError message={errors.password} className="mt-2" />
                            </div>

                            <div>
                                <InputLabel htmlFor="password_confirmation" value="Confirmer le mot de passe" />
                                <TextInput
                                    id="password_confirmation"
                                    type="password"
                                    value={data.password_confirmation}
                                    className="mt-1 block w-full"
                                    onChange={(e) => setData('password_confirmation', e.target.value)}
                                    required
                                />
                            </div>
                        </div>

                        <div className="pt-6">
                            <PrimaryButton type="button" className="w-full justify-center py-4 text-base" onClick={nextStep}>
                                Continuer vers le profil
                            </PrimaryButton>
                        </div>
                    </div>
                )}

                {step === 2 && (
                    <div className="space-y-4 animate-in fade-in slide-in-from-right-4 duration-300">
                        <div className="text-center mb-6">
                            <h1 className="text-2xl font-bold text-gray-900">Parlez-nous de vous</h1>
                            <p className="text-gray-500">Ces informations seront utilisées pour vos factures.</p>
                        </div>

                        <div className="space-y-4">
                            <div>
                                <InputLabel htmlFor="full_name" value="Nom complet ou Nom d'entreprise" />
                                <TextInput
                                    id="full_name"
                                    value={data.full_name}
                                    className="mt-1 block w-full"
                                    onChange={(e) => setData('full_name', e.target.value)}
                                    required
                                />
                                <InputError message={errors.full_name} className="mt-2" />
                            </div>

                            <div>
                                <InputLabel htmlFor="city" value="Ville d'opération" />
                                <select
                                    id="city"
                                    value={data.city}
                                    className="mt-1 block w-full border-gray-300 focus:border-brand focus:ring-brand rounded-md shadow-sm h-[42px]"
                                    onChange={(e) => setData('city', e.target.value)}
                                    required
                                >
                                    <option value="">Sélectionnez votre ville</option>
                                    {cities.map((city) => (
                                        <option key={city.id} value={city.name_fr}>
                                            {city.name_fr} - {city.name_ar}
                                        </option>
                                    ))}
                                </select>
                                <InputError message={errors.city} className="mt-2" />
                            </div>
                        </div>

                        <div className="pt-6 flex gap-4">
                            <button
                                type="button"
                                className="flex-1 px-4 py-2 bg-white border border-gray-200 rounded-md font-semibold text-gray-600 hover:bg-gray-50 transition-colors"
                                onClick={prevStep}
                            >
                                Retour
                            </button>
                            <PrimaryButton type="button" className="flex-1 justify-center py-4" onClick={nextStep}>
                                Suivant
                            </PrimaryButton>
                        </div>
                    </div>
                )}

                {step === 3 && (
                    <div className="space-y-4 animate-in fade-in slide-in-from-right-4 duration-300">
                        <div className="text-center mb-6">
                            <h1 className="text-2xl font-bold text-gray-900">Vérifiez votre mobile</h1>
                            <p className="text-gray-500 text-sm">Nous avons envoyé un code de sécurité au <span className="font-bold text-gray-900">{data.phone}</span></p>
                        </div>

                        <div className="bg-green-50 p-4 rounded-xl flex items-start gap-3 border border-green-100 mb-6">
                            <ShieldCheck className="text-brand shrink-0" size={20} />
                            <p className="text-xs text-green-800 leading-relaxed">
                                <span className="font-bold">Mode démo:</span> Utilisez n'importe quel code à 6 chiffres pour valider cette étape.
                            </p>
                        </div>

                        <div>
                            <InputLabel htmlFor="otp" value="Code OTP" />
                            <TextInput
                                id="otp"
                                value={data.otp}
                                className="mt-2 block w-full text-center text-3xl tracking-[1em] font-mono py-4"
                                maxLength={6}
                                onChange={(e) => setData('otp', e.target.value)}
                                placeholder="000000"
                                required
                            />
                        </div>

                        <div className="pt-6 flex gap-4">
                            <button
                                type="button"
                                className="flex-1 px-4 py-2 bg-white border border-gray-200 rounded-md font-semibold text-gray-600 hover:bg-gray-50 transition-colors"
                                onClick={prevStep}
                            >
                                Retour
                            </button>
                            <PrimaryButton type="button" className="flex-1 justify-center py-4" onClick={nextStep}>
                                Vérifier
                            </PrimaryButton>
                        </div>

                        <div className="text-center mt-4">
                            <button type="button" className="text-sm text-brand font-medium hover:underline">
                                Renvoyer le code
                            </button>
                        </div>
                    </div>
                )}

                {step === 4 && (
                    <div className="space-y-4 animate-in fade-in slide-in-from-right-4 duration-300">
                        <div className="text-center mb-6">
                            <h1 className="text-2xl font-bold text-gray-900">Documents KYC</h1>
                            <p className="text-gray-500 text-sm">Téléchargez une copie de votre CIN ou Registre de Commerce.</p>
                        </div>

                        <div className="border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center hover:border-brand transition-colors cursor-pointer bg-gray-50/50 group"
                             onClick={() => document.getElementById('kyc_file')?.click()}>
                            <input
                                id="kyc_file"
                                type="file"
                                className="hidden"
                                onChange={(e) => setData('kyc_document', e.target.files ? e.target.files[0] : null)}
                            />
                            <div className="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm group-hover:scale-110 transition-transform">
                                <FileUp className="text-brand" size={28} />
                            </div>
                            <p className="text-sm font-semibold text-gray-900">
                                {data.kyc_document ? data.kyc_document.name : 'Cliquez pour télécharger'}
                            </p>
                            <p className="text-xs text-gray-400 mt-1">PDF, JPG ou PNG (max. 5MB)</p>
                        </div>

                        <div className="pt-6 flex gap-4">
                            <button
                                type="button"
                                className="flex-1 px-4 py-2 bg-white border border-gray-200 rounded-md font-semibold text-gray-600 hover:bg-gray-50 transition-colors"
                                onClick={prevStep}
                            >
                                Retour
                            </button>
                            <PrimaryButton className="flex-1 justify-center py-4" disabled={processing}>
                                Finaliser mon compte
                            </PrimaryButton>
                        </div>
                    </div>
                )}

                <div className="mt-10 pt-6 border-t border-gray-100 text-center">
                    <p className="text-sm text-gray-500">
                        Vous avez déjà un compte ?{' '}
                        <Link
                            href={route('login')}
                            className="text-brand font-bold hover:underline"
                        >
                            Connectez-vous
                        </Link>
                    </p>
                </div>
            </form>
        </GuestLayout>
    );
}
