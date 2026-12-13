import { Form, Head } from '@inertiajs/react';
import { KeyRound } from 'lucide-react';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';
import PasskeyVerify from '@/components/passkey-verify';

type Props = {
    status?: string;
    canResetPassword: boolean;
    demoLogin: { email: string; password: string } | null;
};

function fillDemoLogin(demo: { email: string; password: string }) {
    for (const [name, value] of Object.entries(demo)) {
        const input = document.querySelector<HTMLInputElement>(
            `input[name="${name}"]`,
        );

        if (input) {
            input.value = value;
        }
    }
}

export default function Login({ status, canResetPassword, demoLogin }: Props) {
    return (
        <>
            <Head title="Log in" />

            <PasskeyVerify />

            {demoLogin && (
                <div
                    className="mb-6 rounded-lg border border-indigo-200 bg-indigo-50 p-4 text-sm dark:border-indigo-800 dark:bg-indigo-950/60"
                    data-test="demo-login"
                >
                    <div className="flex items-center gap-2 font-medium text-indigo-800 dark:text-indigo-200">
                        <KeyRound className="size-4" /> Demo-Zugang
                    </div>
                    <dl className="mt-2 grid grid-cols-[auto_1fr] gap-x-3 gap-y-1 text-indigo-900 dark:text-indigo-100">
                        <dt className="text-indigo-700 dark:text-indigo-300">
                            E-Mail
                        </dt>
                        <dd className="font-mono">{demoLogin.email}</dd>
                        <dt className="text-indigo-700 dark:text-indigo-300">
                            Passwort
                        </dt>
                        <dd className="font-mono">{demoLogin.password}</dd>
                    </dl>
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        className="mt-3 w-full border-indigo-200 bg-white dark:border-indigo-800 dark:bg-transparent"
                        onClick={() => fillDemoLogin(demoLogin)}
                    >
                        Zugangsdaten einsetzen
                    </Button>
                </div>
            )}

            <Form
                {...store.form()}
                resetOnSuccess={['password']}
                className="flex flex-col gap-6"
            >
                {({ processing, errors }) => (
                    <>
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
                                />
                                <InputError message={errors.email} />
                            </div>

                            <div className="grid gap-2">
                                <div className="flex items-center">
                                    <Label htmlFor="password">Password</Label>
                                    {canResetPassword && (
                                        <TextLink
                                            href={request()}
                                            className="ml-auto text-sm"
                                            tabIndex={5}
                                        >
                                            Forgot your password?
                                        </TextLink>
                                    )}
                                </div>
                                <PasswordInput
                                    id="password"
                                    name="password"
                                    required
                                    tabIndex={2}
                                    autoComplete="current-password"
                                    placeholder="Password"
                                />
                                <InputError message={errors.password} />
                            </div>

                            <div className="flex items-center space-x-3">
                                <Checkbox
                                    id="remember"
                                    name="remember"
                                    tabIndex={3}
                                />
                                <Label htmlFor="remember">Remember me</Label>
                            </div>

                            <Button
                                type="submit"
                                className="mt-4 w-full"
                                tabIndex={4}
                                disabled={processing}
                                data-test="login-button"
                            >
                                {processing && <Spinner />}
                                Log in
                            </Button>
                        </div>

                        <div className="text-center text-sm text-muted-foreground">
                            Don't have an account?{' '}
                            <TextLink href={register()} tabIndex={5}>
                                Sign up
                            </TextLink>
                        </div>
                    </>
                )}
            </Form>

            {status && (
                <div className="mb-4 text-center text-sm font-medium text-green-600">
                    {status}
                </div>
            )}
        </>
    );
}

Login.layout = {
    title: 'Log in to your account',
    description: 'Enter your email and password below to log in',
};
