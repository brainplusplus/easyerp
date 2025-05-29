import preset from '../../../../../../vendor/filament/filament/tailwind.config.preset'

export default {
    presets: [preset],
    // important: true,
    content: [
        './app/Filament/**/*.php',
        './resources/views/filament/**/*.blade.php',
        './vendor/filament/**/*.blade.php',
    ],
    theme: {
        extend: {

        }
    }
}
