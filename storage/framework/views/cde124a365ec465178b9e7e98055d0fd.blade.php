<x-filament::button
    color="primary"
    icon="heroicon-m-paper-airplane"
    icon-position="after"
    type="submit"
    wire:target="register"
    wire:loading.attr="disabled"
    class="w-full sm:w-auto"
>
    <span wire:loading.remove wire:target="register">Kirim Registrasi Vendor</span>
    <span wire:loading wire:target="register">Sedang mengirim...</span>
</x-filament::button>