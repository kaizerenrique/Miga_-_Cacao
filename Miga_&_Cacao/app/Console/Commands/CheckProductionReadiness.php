<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckProductionReadiness extends Command
{
    protected $signature = 'app:check-production';

    protected $description = 'Revisa la configuración del entorno antes de desplegar a producción';

    public function handle(): int
    {
        $checks = [
            [
                'label' => 'APP_ENV es production',
                'passes' => app()->environment('production'),
                'hint' => 'Configura APP_ENV=production en el archivo .env del servidor.',
            ],
            [
                'label' => 'APP_DEBUG está desactivado',
                'passes' => ! config('app.debug'),
                'hint' => 'Configura APP_DEBUG=false para no exponer detalles internos.',
            ],
            [
                'label' => 'APP_KEY está definida',
                'passes' => filled(config('app.key')),
                'hint' => 'Ejecuta php artisan key:generate.',
            ],
            [
                'label' => 'APP_URL usa HTTPS',
                'passes' => str_starts_with((string) config('app.url'), 'https://'),
                'hint' => 'Configura APP_URL con el dominio https:// del sitio.',
            ],
            [
                'label' => 'Cookies de sesión seguras',
                'passes' => (bool) config('session.secure'),
                'hint' => 'Configura SESSION_SECURE_COOKIE=true (requiere HTTPS).',
            ],
            [
                'label' => 'Sesiones cifradas',
                'passes' => (bool) config('session.encrypt'),
                'hint' => 'Recomendado SESSION_ENCRYPT=true.',
            ],
            [
                'label' => 'Correo configurado para envío real',
                'passes' => ! in_array(config('mail.default'), ['log', 'array'], true),
                'hint' => 'Configura MAIL_MAILER=smtp (u otro proveedor) con sus credenciales.',
            ],
            [
                'label' => 'Contraseña inicial del administrador personalizada',
                'passes' => (string) config('admin.user.password') !== 'MigaCacao2026!',
                'hint' => 'Define ADMIN_PASSWORD con una contraseña segura.',
            ],
            [
                'label' => 'Enlace público de almacenamiento',
                'passes' => file_exists(public_path('storage')),
                'hint' => 'Ejecuta php artisan storage:link.',
            ],
        ];

        $this->info('Revisión de preparación para producción — Miga & Cacao');
        $this->newLine();

        $failures = 0;

        foreach ($checks as $check) {
            if ($check['passes']) {
                $this->line('  <fg=green>✔</> '.$check['label']);

                continue;
            }

            $failures++;
            $this->line('  <fg=red>✖</> '.$check['label']);
            $this->line('      <fg=yellow>'.$check['hint'].'</>');
        }

        $this->newLine();

        if ($failures === 0) {
            $this->info('Todo listo: el entorno cumple las verificaciones de producción.');

            return self::SUCCESS;
        }

        $this->error("Se encontraron {$failures} punto(s) por ajustar antes del despliegue.");

        return self::FAILURE;
    }
}
