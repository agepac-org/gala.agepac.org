<!DOCTYPE html>
<html class="bg-universe antialiased" lang="fr">
<head>
    <meta charSet="utf-8"/>
    <meta name="viewport" content="width=device-width"/>
    <title>Le Bal des Pilotes - Le Gala des 30 ans de l’AGEPAC</title>
    <meta name="description" content=""/>

    <link rel="icon" href="{{ asset('icon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="rgb(0, 10, 51)">

    <!-- Fonts -->
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap">
    <!-- / Fonts -->

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if(config('services.cloudflare-analytics.token'))
        <script
            defer
            src='https://static.cloudflareinsights.com/beacon.min.js'
            data-cf-beacon='{"token": "{{ config('services.cloudflare-analytics.token') }}"}'
        ></script>
    @endif
</head>

<body>
<div>
    <header class="relative z-50 pb-11 lg:pt-11">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-center sm:justify-between lg:flex-nowrap">
            <div class="mt-10 lg:mt-0 lg:grow lg:basis-0">
                <x-logo class="h-16 w-auto text-slate-900" aria-hidden="true" />
            </div>
            <div class="order-first -mx-4 flex flex-auto basis-full overflow-x-auto whitespace-nowrap border-b border-white/25 py-4 text-white sm:-mx-6 lg:order-none lg:mx-0 lg:basis-auto lg:border-0 lg:py-0">
                <div class="mx-auto flex flex-col items-center gap-1">
                    <p class="text-2xl md:text-3xl lg:text-4xl font-medium">
                        Le Bal des Pilotes
                    </p>
                    <div class="text-sm sm:text-base mx-auto flex items-center gap-4 px-4">
                        <p>
                            10 décembre 2022
                        </p>
                        <svg aria-hidden="true" viewBox="0 0 6 6" class="h-1.5 w-1.5 overflow-visible fill-current stroke-current">
                            <path d="M3 0L6 3L3 6L0 3Z" stroke-width="2" stroke-linejoin="round" />
                        </svg>
                        <p>
                            Aéroclub de France, Paris
                        </p>
                    </div>
                </div>
            </div>
            <div class="hidden sm:mt-10 sm:flex lg:mt-0 lg:grow lg:basis-0 lg:justify-end">
                <x-button.gold class="inline-flex justify-center" href="https://www.billetweb.fr/le-bal-des-pilotes-gala-des-30-ans">
                    Obtenir mes billets !
                </x-button.gold>
            </div>
        </div>
    </header>
    <main>
        <div class="relative pt-10 sm:pt-6 md:pt-10 pb-20 sm:py-24">
            <div class="absolute inset-x-0 -top-36 -bottom-14 overflow-hidden bg-universe">
                <x-sparkles-side class="hidden lg:block absolute bottom-0 left-0 -scale-x-100 sm:left-1/2 sm:translate-y-[-6%] sm:translate-x-[-120%] lg:translate-x-[-158%] xl:translate-x-[-165%]" />
                <x-sparkles-side class="hidden lg:block absolute bottom-0 right-0 sm:right-1/2 sm:translate-y-[-6%] sm:translate-x-[120%] lg:translate-x-[158%] xl:translate-x-[165%]" />
                <x-sparkles-side class="lg:hidden absolute top-0 right-0 rotate-90 translate-y-[-64%] translate-x-[-15%] md:scale-[115%] md:translate-y-[-68%] md:translate-x-[-23%]" />
                <div class="absolute inset-x-0 top-0 h-32 sm:h-40 bg-gradient-to-b from-universe"></div>
                <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-universe via-universe"></div>
            </div>
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative">
                <div class="mx-auto max-w-2xl lg:max-w-4xl lg:px-12">
                    <h1 class="mx-auto flex flex-col w-auto font-display text-4xl font-bold tracking-tighter text-white sm:text-5xl lg:text-7xl">
                        <span class="sr-only">Le Bal des Pilotes - </span>
                        <span class="">30 ans</span>
                        <x-text-rotate :options="['de l’AGEPAC', 'de passion', 'de compagnonnage', 'de résilience', 'de rayonnement', 'de partage']" />
                    </h1>
                    <div class="mt-6 space-y-6 font-sans text-2xl tracking-tight text-gray-100">
                        <p>
                            2022 marque le trentième anniversaire de l’AGEPAC. Fondée en 1992, notre association de loi
                            1901 constituée par les Élèves Pilotes de Ligne (EPL) issus de la formation ENAC travaille
                            depuis 30 ans à la promotion de la filière d’État, ainsi qu’à la promotion de l’aviation en
                            général.
                        </p>
                        <p>
                            Le Bal des Pilotes viendra conclure cette année d’anniversaire autour d’un évènement qui
                            mettra en valeur les engagements des EPL dans l’aéronautique, les promotions d’EPL diplômés,
                            et encouragera nos partenaires à soutenir deux causes qui nous tiennent à coeur :
                            <span class="text-[#D2AA51] font-medium">la diversité dans les cockpits</span>
                            et
                            <span class="text-[#D2AA51] font-medium">la préservation de l’environnement par le monde aéronautique</span>.
                        </p>
                    </div>
                    <x-button.gold class="inline-flex justify-center mt-10 w-full sm:hidden" href="https://www.billetweb.fr/le-bal-des-pilotes-gala-des-30-ans">
                        Obtenir mes billets !
                    </x-button.gold>
                </div>
            </div>
        </div>

        <div class="relative mx-auto max-w-7xl mb-8 md:mb-16">
            <div class="h-56 sm:h-72 md:absolute md:left-0 md:h-full md:w-1/2">
                <img
                    class="h-full w-full object-cover md:rounded-5xl"
                    src="https://www.transavia.com/fr/-/media/Images/Public/Backgrounds/Destinations/JMK2.jpg?h=833&sc=1&w=2000&useCustomFunctions=1&cropX=0&cropY=1&hash=9D8B677C8F8A635FA7FE2D80B9CBF95B"
                    alt="Femme portant un grand chapeau blanc regardant Mykonos et ses bâtisses bleues et blanches au-delà d’une mer bleue"
                />
            </div>
            <div class="relative mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
                <div class="md:ml-auto md:w-1/2 md:pl-10">
                    <h2 class="text-lg font-semibold text-gray-300">
                        Gagnez un voyage pour deux !
                    </h2>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                        Participez à notre tombola
                    </p>
                    <p class="mt-3 text-lg text-gray-300">
                        Le Gala des 30 ans de l’AGEPAC ne serait pas un anniversaire sans cadeaux ! C’est pourquoi nous
                        vous proposons une tombola avec des lots exclusifs : un voyage pour deux avec Transavia, des
                        maquettes d’avions, des gravures…
                    </p>
                    <div class="mt-8">
                        <div class="inline-flex rounded-md shadow">
                            <a
                                href="https://www.helloasso.com/associations/agepac/evenements/tombola-gala-30-ans-agepac"
                                class="inline-flex items-center justify-center rounded-md border border-transparent bg-white px-5 py-3 text-base font-medium text-gray-900 hover:bg-gray-50"
                            >
                                Acheter des billets de tombola
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <section id="newsletter" aria-label="Newsletter">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="relative -mx-4 overflow-hidden bg-blue-900/20 py-20 px-4 sm:-mx-6 sm:px-6 md:mx-0 md:rounded-5xl md:px-16 xl:px-24 xl:py-36">
                    <x-sparkles-top-left class="absolute right-0 bottom-0 -scale-100 translate-x-[8%] translate-y-[6%] blur-sm" />
                    <div class="relative mx-auto grid max-w-2xl grid-cols-1 gap-x-32 gap-y-14 xl:max-w-none xl:grid-cols-2">
                        <div>
                            <p class="font-display text-4xl font-medium tracking-tighter text-white sm:text-5xl">
                                Suivez les actualités du Gala
                            </p>
                            <p class="mt-4 text-lg tracking-tight text-white">
                                Recevez des mises à jour sur le Bal des Pilotes.
                            </p>
                        </div>
                        <form
                            action="https://agepac.mailcoach.app/subscribe/{{ config('services.mailcoach.list-key') }}"
                            method="post"
                        >
                            <input type="hidden" name="tags" value="origin:landing-page">

                            <h3 class="text-lg font-semibold tracking-tight text-white">
                                Abonnez-vous à notre newsletter
                                <span aria-hidden="true">↓</span>
                            </h3>
                            <div class="mt-5 flex rounded-3xl bg-white py-2.5 pr-2.5 shadow-xl shadow-universe/5 focus-within:ring-2 focus-within:ring-universe overflow-hidden">
                                <input
                                    type="email"
                                    name="email"
                                    required
                                    placeholder="Adresse email"
                                    aria-label="Adresse email"
                                    class="-my-2.5 flex-auto bg-transparent pl-6 pr-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:outline-none"
                                />
                                <button class="inline-flex justify-center rounded-2xl bg-universe p-4 text-base font-semibold text-white hover:brightness-200 focus:outline-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-universe active:text-white/70" type="submit">
                                    <span class="sr-only sm:not-sr-only">Je m’abonne !</span>
                                    <span class="sm:hidden">
                                        <svg aria-hidden="true" viewBox="0 0 24 24" class="h-6 w-6">
                                            <path d="m14 7 5 5-5 5M19 12H5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                </button>
                            </div>
                            <p class="mt-4 pl-3 text-sm text-gray-200">
                                Promis, on ne vous spammera pas !
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col items-center justify-between md:flex-row">
            <a href="https://agepac.org/" title="Retour vers le site de l’AGEPAC">
                <svg aria-hidden="true" viewBox="0 0 5598 980" class="h-12 w-auto fill-current text-white">
                    <path d="M4329.41 836.46 4309.66 978h-28.58l-58.56-95.85-13.27 95.85h-30.09l19.96-141.54h30.09l57.45 92.4 12.66-92.4h30.09Zm-253.12-1.82c20.53 0 37.28 6.01 50.25 18.03 12.97 12.02 19.45 27.52 19.45 46.5 0 23.85-7.63 43.25-22.89 58.21-15.27 14.96-34.82 22.44-58.67 22.44-20.67 0-37.72-6.18-51.16-18.54-13.44-12.36-20.16-28.1-20.16-47.21 0-22.77 7.88-41.69 23.65-56.79 15.77-15.1 35.62-22.64 59.53-22.64Zm-11.65 119.04c13.98 0 25.85-5.1 35.61-15.29 9.76-10.21 14.64-22.6 14.64-37.19 0-11.69-3.83-21.34-11.5-28.98-7.67-7.63-17.38-11.44-29.13-11.44-13.64 0-25.4 5.09-35.26 15.29s-14.79 22.4-14.79 36.58c0 12.09 3.77 21.95 11.3 29.59 7.53 7.63 17.24 11.44 29.13 11.44Zm-107.99-117.22L3936.69 978h-30.09l19.96-141.54h30.09Zm-70.39 0-3.35 23.71h-46L3820.3 978h-30.1l16.62-117.83h-44.88l3.34-23.71h120.98Zm-172.23-1.82L3738.96 978h-30.9l-4.36-30.9h-43.97l-13.78 30.9h-33.13l69.3-143.36h31.91Zm-45.59 92.3h32.73l-7.5-62.62-25.23 62.62Zm-74.04-90.48L3574.44 978h-30.09l19.96-141.54h30.09Zm-79.4 8.57-13.24 24.53c-11.21-6.59-20.59-7.7-32.29-7.7-19.26 0-30.7 6.28-41.35 17.22-10.65 10.94-13.9 20.28-13.9 35.07 0 11.55 4.64 21.1 11.99 27.96 7.35 6.85 14.64 10.1 27.09 10.16 20.1.1 26.53-3.03 41.61-9.22l11.16 24.98c-17.55 7.96-29.09 11.79-52.7 11.79-20.69 0-37.43-5.97-50.22-17.93-12.8-11.96-19.19-27.56-19.19-46.81 0-23.57 8.64-42.87 25.92-57.9 17.29-15.03 35.36-23.18 62.78-23.18 11.98 0 27.06.9 42.34 11.03Zm-241.44-10.39c20.54 0 37.29 6.01 50.26 18.03 12.97 12.02 19.45 27.52 19.45 46.5 0 23.85-7.63 43.25-22.9 58.21-15.26 14.96-34.82 22.44-58.66 22.44-20.67 0-37.73-6.18-51.17-18.54-13.44-12.36-20.16-28.1-20.16-47.21 0-22.77 7.89-41.69 23.66-56.79 15.77-15.1 35.61-22.64 59.52-22.64Zm-11.65 119.04c13.98 0 25.85-5.1 35.61-15.29 9.76-10.21 14.64-22.6 14.64-37.19 0-11.69-3.83-21.34-11.5-28.98-7.66-7.63-17.37-11.44-29.12-11.44-13.65 0-25.4 5.09-35.26 15.29-9.87 10.2-14.79 22.4-14.79 36.58 0 12.09 3.76 21.95 11.29 29.59 7.53 7.63 17.24 11.44 29.13 11.44Zm-107.27-107.9-4.16 24.92c-5.07-3.64-10.92-6.63-17.58-8.96-6.65-2.33-12.48-3.5-17.47-3.5-5.68 0-10.41 1.47-14.19 4.41-3.78 2.94-5.67 6.67-5.67 11.2 0 2.7 1.06 5.41 3.19 8.15s8.85 7.48 20.16 14.24c11.31 6.75 18.93 13.39 22.85 19.9 3.91 6.52 5.87 13.29 5.87 20.32 0 12.5-4.32 22.85-12.96 31.05-8.65 8.21-20.3 12.31-34.96 12.31-18.58 0-34.62-4.49-48.13-13.47l4.56-24.62c6.08 4.32 12.85 7.82 20.32 10.48 7.46 2.67 14.03 4.01 19.7 4.01 6.15 0 11.08-1.44 14.8-4.31 3.71-2.87 5.57-6.64 5.57-11.3 0-3.24-1.2-6.51-3.6-9.82-2.4-3.31-9.28-8.48-20.67-15.51-11.38-7.02-18.86-13.5-22.44-19.45-3.58-5.94-5.37-12.09-5.37-18.44 0-12.16 4.73-22.32 14.19-30.5 9.45-8.17 21.31-12.25 35.56-12.25 14.25 0 27.73 3.71 40.43 11.14Zm-128.86 0-4.16 24.92c-5.06-3.64-10.92-6.63-17.57-8.96-6.66-2.33-12.48-3.5-17.48-3.5-5.68 0-10.4 1.47-14.19 4.41-3.78 2.94-5.67 6.67-5.67 11.2 0 2.7 1.06 5.41 3.19 8.15s8.85 7.48 20.16 14.24c11.32 6.75 18.93 13.39 22.85 19.9 3.92 6.52 5.88 13.29 5.88 20.32 0 12.5-4.33 22.85-12.97 31.05-8.65 8.21-20.3 12.31-34.96 12.31-18.57 0-34.61-4.49-48.12-13.47l4.56-24.62c6.08 4.32 12.85 7.82 20.31 10.48 7.47 2.67 14.03 4.01 19.71 4.01 6.14 0 11.07-1.44 14.79-4.31 3.72-2.87 5.57-6.64 5.57-11.3 0-3.24-1.2-6.51-3.59-9.82-2.4-3.31-9.29-8.48-20.67-15.51-11.39-7.02-18.87-13.5-22.45-19.45-3.58-5.94-5.36-12.09-5.36-18.44 0-12.16 4.72-22.32 14.18-30.5 9.46-8.17 21.31-12.25 35.56-12.25 14.25 0 27.73 3.71 40.43 11.14Zm-160.37-11.14L2890.34 978h-30.91l-4.35-30.9h-43.97l-13.78 30.9h-33.14l69.31-143.36h31.91Zm-45.59 92.3h32.72l-7.49-62.62-25.23 62.62Zm-122.86-90.48-3.34 23.71h-46L2631 978h-30.09l16.62-117.83h-44.89l3.35-23.71h120.97Zm-219.54-1.82c20.54 0 37.29 6.01 50.26 18.03 12.97 12.02 19.45 27.52 19.45 46.5 0 23.85-7.63 43.25-22.9 58.21-15.26 14.96-34.82 22.44-58.66 22.44-20.67 0-37.73-6.18-51.17-18.54-13.44-12.36-20.16-28.1-20.16-47.21 0-22.77 7.89-41.69 23.66-56.79 15.77-15.1 35.61-22.64 59.52-22.64Zm-11.65 119.04c13.98 0 25.85-5.1 35.62-15.29 9.75-10.21 14.64-22.6 14.64-37.19 0-11.69-3.84-21.34-11.5-28.98-7.67-7.63-17.38-11.44-29.13-11.44-13.65 0-25.4 5.09-35.26 15.29s-14.79 22.4-14.79 36.58c0 12.09 3.76 21.95 11.29 29.59 7.53 7.63 17.24 11.44 29.13 11.44Zm-156.62-117.22-16.51 117.93h64.34l-3.35 23.61h-94.43l19.96-141.54h29.99Zm-82.25 0L2206.94 978h-30.09l19.96-141.54h30.09Zm-171.81 0h46.2c13.85 0 25.09 3.76 33.74 11.3 8.64 7.53 12.97 17.81 12.97 30.85 0 14.92-4.65 26.34-13.93 34.24-9.29 7.91-21.74 11.86-37.34 11.86h-23.81l-7.5 53.29h-30.09l19.76-141.54Zm26.95 22.39-5.98 43.67h12.66c9.06 0 16.01-2.03 20.88-6.08 4.86-4.05 7.29-9.59 7.29-16.62 0-6.48-2.38-11.6-7.14-15.35s-11.57-5.62-20.42-5.62h-7.29Zm-155.08-13.82-13.24 24.53c-11.2-6.59-20.58-7.7-32.28-7.7-19.26 0-30.69 6.28-41.34 17.22-10.65 10.94-13.89 20.28-13.89 35.07 0 11.55 4.64 21.1 11.98 27.96 7.35 6.85 14.64 10.1 27.09 10.16 20.09.1 26.51-3.03 41.59-9.22l11.16 24.98c-17.55 7.96-29.08 11.79-52.68 11.79-20.69 0-37.42-5.97-50.21-17.93s-19.18-27.56-19.18-46.81c0-23.57 8.64-42.87 25.92-57.9 17.28-15.03 35.34-23.18 62.75-23.18 11.98 0 27.05.9 42.33 11.03Zm-189.55-10.39L1762.34 978h-30.9l-4.36-30.9h-43.97l-13.78 30.9h-33.13l69.3-143.36h31.91Zm-45.59 92.3h32.73l-7.5-62.62-25.23 62.62Zm-77.79-90.48L1594.27 978h-28.57l-58.56-95.85-13.27 95.85h-30.1l19.96-141.54h30.09l57.45 92.4 12.67-92.4h30.09Zm-169.03-.3-3.33 23.62-72.85-.03-4.75 33.33h51.23l-3.34 23.71h-51.23l-5.17 37.19h73.41l-3.35 23.6h-103.47l19.95-141.54 102.9.12Zm-219.97-.04-3.33 23.63-72.86-.03-4.76 33.34h51.24l-3.34 23.72h-51.24l-5.17 37.19H1209l-3.35 23.61h-103.5L1122.1 836l102.93.12Zm-155.91.34L1049.26 978h-30.09l8.31-57.65h-72.24L947.13 978h-30.09L937 836.46h30.09l-7.9 56.03h72.04l7.8-56.03h30.09Zm-172.22 0-3.35 23.71h-45.99L830.94 978h-30.09l16.61-117.83h-44.88l3.34-23.71H896.9ZM4209.11 669c100.03-88.91 165.57-215.42 165.57-352.61 0-137.86-46.55-243.04-117.32-316.39H5598c-21.76 29.43-43.99 58.67-67.1 87h-821.13a957.198 957.198 0 0 1-5.27 37h795.57a2298.992 2298.992 0 0 1-77.01 86h-736.61a953.522 953.522 0 0 1-10.36 37h711.35a2304.11 2304.11 0 0 1-91.56 88h-651.12a959.858 959.858 0 0 1-16.17 37h318.33a1489.785 1489.785 0 0 1-75.12 85H4584a967.351 967.351 0 0 1-22.99 37h274.26a1509.034 1509.034 0 0 1-94.97 85.36l-241.87-.11a968.153 968.153 0 0 1-83.85 89.75h-205.47ZM3888.7 670c-166.43 0-311.56-129.85-311.56-313.26C3577.14 166.2 3743.52 0 3935.95 0c101.12 0 205.07 46.39 263.45 141l-107.56 72.65c-36.52-59.23-101.58-88.27-164.87-88.27-120.41 0-224.53 104-224.53 223.23 0 114.76 90.82 196.01 194.96 196.01 69.69 0 135.55-35.32 177.6-88.63l97.53 72.36C4105.33 613.55 4000.07 670 3888.7 670ZM3389.29 8.98 3502 662h-143l-20.21-143.02h-203.54L3071 662h-153L3235.61 8.98h153.68Zm-213.71 416.96h151.49l-33.83-281.43-117.66 281.43ZM2558.52 8.42h213.05c63.85 0 115.71 17.37 155.58 52.13 39.86 34.75 59.8 82.21 59.8 142.37 0 68.88-21.41 121.56-64.24 158.03s-100.22 54.7-172.17 54.7h-109.79L2606 662h-139l91.52-653.58Zm124.28 103.32-27.57 201.52h58.4c41.74 0 73.82-9.35 96.25-28.05 22.42-18.71 33.64-44.26 33.64-76.68 0-29.93-10.98-53.54-32.94-70.84-21.96-17.3-53.34-25.95-94.15-25.95h-33.63ZM2435.15 8.98l-15.36 109.01-336.15-.17-21.96 153.83h236.41l-15.42 109.4h-236.41l-23.83 171.59h338.73L2346 662h-478l92-653 475.15-.02ZM1815.24 23.85l-15.89 120.62c-58.56-15.89-116.34-23.84-173.34-23.84-96.55 0-175.04 23.22-235.47 69.66-60.43 46.45-90.64 106.45-90.64 180.01 0 56.11 18.77 99.98 56.3 131.62 37.53 31.63 87.91 47.45 151.14 47.45 33.02 0 65.57-4.05 97.65-12.15l16.35-115.96h-119.6l14.01-103.33h258.37l-46.72 332.9c-51.39 12.78-118.98 19.17-202.77 19.17-118.05 0-209-27.43-272.85-82.29-63.85-54.86-95.78-125.61-95.78-212.27 0-103.17 41.35-191.54 124.05-265.1C1362.74 36.78 1478.06 0 1626.01 0c71.96 0 135.03 7.95 189.23 23.85ZM12.741 624.29s116.377-26.64 201.612-46.14c78.077-17.86 155.307-76.14 177.717-95.62C574 324.36 936 9 936 9h190L909 662H762l156.36-470.98S540.73 519.05 415.78 627.6c-24.78 21.52-56.21 34.41-83.5 34.41C262.844 662.01 0 662 0 662l12.741-37.71Z"/>
                </svg>
            </a>
            <p class="mt-6 text-base text-slate-400 md:mt-0">
                Copyright ©
                2022
                AGEPAC, Association loi 1901. Tous droits réservés.
            </p>
        </div>
    </footer>
</div>
</body>
</html>

