import InputError from '@/components/input-error';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthLayout from '@/layouts/auth-layout';
//import { register } from '@/routes'; // Asumiendo que esta es tu ruta de registro
// import { request } from '@/routes/password'; // Asumiendo esta es tu ruta de recuperación de password
import { Head, useForm } from '@inertiajs/react'; // Usaremos useForm directamente
import { LoaderCircle } from 'lucide-react';
import { useEffect } from 'react';

interface LoginProps {
    status?: string;
    canResetPassword: boolean;
}

export default function Login({ status, canResetPassword }: LoginProps) {
    // Usar useForm de Inertia directamente
    const { data, setData, post, processing, errors, reset } = useForm({
        email: '',
        password: '',
        remember: false,
    });

    useEffect(() => {
        return () => {
            reset('password');
        };
    }, []);

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        // Apuntar a tu nueva ruta de login, definida en routes/web.php
        post(route('login'));
    };

    return (
        <AuthLayout title="Bienvenido a mi portafolio" description="Ingresa para que puedas conocer un poco de mi trabajo.">
            <Head title="Log in" />

            <form onSubmit={submit} className="flex flex-col gap-6">
                {/* El contenido del formulario es el mismo, pero ahora usa 'data', 'setData', 'errors' */}
                {/* ... (tu JSX actual) ... */}

                <div className="grid gap-6">
                    <div className="grid gap-2">
                        <Label htmlFor="email">Email address</Label>
                        <Input
                            id="email"
                            type="email"
                            name="email"
                            required
                            autoFocus
                            tabIndex={1}
                            autoComplete="email"
                            placeholder="email@example.com"
                            value={data.email} // Conectar al estado de useForm
                            onChange={(e) => setData('email', e.target.value)} // Actualizar estado
                        />
                        <InputError message={errors.email} />
                    </div>

                    <div className="grid gap-2">
                        <div className="flex items-center">
                            <Label htmlFor="password">Password</Label>
                            {canResetPassword && (
                                // <TextLink href={request()} className="ml-auto text-sm" tabIndex={5}>
                                <TextLink href="" className="ml-auto text-sm" tabIndex={5}>
                                    Forgot password?
                                </TextLink>
                            )}
                        </div>
                        <Input
                            id="password"
                            type="password"
                            name="password"
                            required
                            tabIndex={2}
                            autoComplete="current-password"
                            placeholder="Password"
                            value={data.password} // Conectar al estado de useForm
                            onChange={(e) => setData('password', e.target.value)} // Actualizar estado
                        />
                        <InputError message={errors.password} />
                    </div>

                    <div className="flex items-center space-x-3">
                        <Checkbox
                            id="remember"
                            name="remember"
                            tabIndex={3}
                            checked={data.remember} // Conectar al estado de useForm
                            // onCheckedChange={(checked) => setData('remember', checked)} // Actualizar estado
                            onCheckedChange={(checked) => setData('remember', false)} // Actualizar estado
                        />
                        <Label htmlFor="remember">Remember me</Label>
                    </div>

                    <Button type="submit" className="mt-4 w-full" tabIndex={4} disabled={processing}>
                        {processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                        Log in
                    </Button>
                </div>

                <div className="text-center text-sm text-muted-foreground">
                    Don't have an account?{' '}
                    {/* <TextLink href={register()} tabIndex={5}> */}
                    <TextLink href="" tabIndex={5}>
                        Sign up
                    </TextLink>
                </div>
            </form>

            {status && <div className="mb-4 text-center text-sm font-medium text-green-600">{status}</div>}
        </AuthLayout>
    );
}