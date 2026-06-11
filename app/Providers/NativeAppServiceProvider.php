<?php

namespace App\Providers;

use Native\Laravel\Facades\Window;
use Native\Laravel\Contracts\ProvidesPhpIni;

class NativeAppServiceProvider implements ProvidesPhpIni
{
    /**
     * Executed once the native application has been booted.
     */
    public function boot(): void
    {
        Window::open()
            ->id('main') // Un identificador único para tu ventana principal
            ->title('Elionetlist') // El título que aparece en la barra superior
            ->maximized() // Esto hace que abra ocupando toda la pantalla
            ->showDevTools(false); // Esto oculta la consola de inspeccionar
    }

    /**
     * Return an array of php.ini directives to be set.
     */
    public function phpIni(): array
    {
        return [
            'memory_limit' => '512M',
            'display_errors' => '0',
        ];
    }
}