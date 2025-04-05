<x-app-layout>
    @section('title', 'Habborn - COMEBACK!')
    <div class="w-screen h-screen bg-cover bg-center bg-maintenance">
        <div class="md:block hidden w-52 h-52 bg-red-500 blur-[120px] absolute rounded-full opacity-15"></div>
        <div class="md:block hidden w-52 h-52 bg-red-500 blur-[120px] absolute bottom-0 right-0 rounded-full opacity-15"></div>
        <div class="container max-w-7xl h-screen mx-auto flex flex-col justify-center items-center gap-y-10 z-50 relative">
            <div class="flex relative animate-pulse">
                <img src="{{ asset('assets/images/logo.png') }}" class="select-none" alt="" />
                <div class="text-white absolute bottom-0 -right-4 text-xs font-semibold select-none">{{ config('hotel.maintenance.version') }}</div>
            </div>
            <div class="flex flex-col md:max-w-sm max-w-xs text-center gap-y-2 select-none">
                <div class="text-white font-bold uppercase">{{ config('hotel.maintenance.title') }}</div>
                <div class="text-xs text-white/50 select-none">{!! config('hotel.maintenance.description') !!}</div>
            </div>

            <div class="px-12 py-2.5 button-maintenance hover:scale-105 delay-75 transition border border-red-600 text-xs rounded-md text-white font-medium shadow cursor-pointer select-none">
                Login
            </div>

            <div class="flex gap-2">
                <div class="p-2 bg-black/10 rounded-2xl text-center w-18 h-18 shadow border border-white/5 flex flex-col items-center justify-center cursor-pointer select-none">
                    <div id="maintenance_days" class="text-3xl font-bold text-white">00</div>
                    <div class="text-[9px] text-white uppercase">dias</div>
                </div>
                <div class="p-2 bg-black/10 rounded-2xl text-center w-18 h-18 shadow border border-white/5 flex flex-col items-center justify-center cursor-pointer select-none">
                    <div id="maintenance_hours" class="text-3xl font-bold text-white">00</div>
                    <div class="text-[9px] text-white uppercase">horas</div>
                </div>
                <div class="p-2 bg-black/10 rounded-2xl text-center w-18 h-18 shadow border border-white/5 flex flex-col items-center justify-center cursor-pointer select-none">
                    <div id="maintenance_minutes" class="text-3xl font-bold text-white">00</div>
                    <div class="text-[9px] text-white uppercase">minutos</div>
                </div>
                <div class="p-2 bg-black/10 rounded-2xl text-center w-18 h-18 shadow border border-white/5 flex flex-col items-center justify-center cursor-pointer select-none">
                    <div id="maintenance_seconds" class="text-3xl font-bold text-white">00</div>
                    <div class="text-[9px] text-white uppercase">segundos</div>
                </div>
            </div>

            <div class="flex">
                <a href="#" target="_blank" class="text-white hover:opacity-50 flex items-center gap-1 text-xs px-2 cursor-pointer select-none">
                    <i class="fa-brands fa-discord"></i>
                    <div class="text-white">Discord</div>
                </a>
                <a href="#" target="_blank" class="text-white hover:opacity-50 flex items-center gap-1 text-xs px-2 border-l border-white/5 cursor-pointer select-none">
                    <i class="fa-brands fa-twitter"></i>
                    <div class="text-white">Twitter</div>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
