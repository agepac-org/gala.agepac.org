<div class="relative pt-10 pb-20 sm:py-24 sm:pt-6 md:pt-10">
    <div class="bg-universe absolute inset-x-0 -top-36 -bottom-14 overflow-hidden">
        <x-sparkles-side class="absolute bottom-0 left-0 hidden -scale-x-100 sm:left-1/2 sm:translate-x-[-120%] sm:translate-y-[-6%] lg:block lg:translate-x-[-158%] xl:translate-x-[-165%]" />
        <x-sparkles-side class="absolute right-0 bottom-0 hidden sm:right-1/2 sm:translate-x-[120%] sm:translate-y-[-6%] lg:block lg:translate-x-[158%] xl:translate-x-[165%]" />
        <x-sparkles-side class="absolute top-0 right-0 translate-x-[-15%] translate-y-[-64%] rotate-90 md:translate-x-[-23%] md:translate-y-[-68%] md:scale-[115%] lg:hidden" />
        <div class="from-universe absolute inset-x-0 top-0 h-32 bg-gradient-to-b sm:h-40"></div>
        <div class="from-universe via-universe absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t"></div>
    </div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl lg:max-w-4xl lg:px-12">
            <h1 class="font-display mx-auto flex w-auto flex-col text-4xl font-bold tracking-tighter text-white sm:text-5xl lg:text-7xl">
                <span class="sr-only">Le Bal des Pilotes - </span>
                <span class="">30 ans</span>
                <x-text-rotate :options="['de l’AGEPAC', 'de passion', 'de compagnonnage', 'de résilience', 'de rayonnement', 'de partage']" />
            </h1>
            <div class="mt-6 space-y-6 font-sans text-2xl tracking-tight text-gray-100">
                <p>
                    2022 marque le trentième anniversaire de l'AGEPAC. Fondée en 1992, notre association de loi 1901
                    constituée par les Élèves Pilotes de Ligne (EPL) issus de la formation ENAC travaille depuis 30 ans
                    à la promotion de la filière d'État, ainsi qu'à la promotion de l'aviation en général.
                </p>
                <p>
                    Le Bal des Pilotes viendra conclure cette année d'anniversaire autour d'un évènement qui mettra en
                    valeur les engagements des EPL dans l'aéronautique, les promotions d'EPL diplômés, et encouragera
                    nos partenaires à soutenir deux causes qui nous tiennent à coeur :
                    <span class="font-medium text-[#D2AA51]">la diversité dans les cockpits</span>
                    et
                    <span class="font-medium text-[#D2AA51]"
                        >la préservation de l'environnement par le monde aéronautique</span
                    >.
                </p>
            </div>
            <x-button.gold
                class="mt-10 inline-flex w-full justify-center sm:hidden"
                href="https://www.billetweb.fr/le-bal-des-pilotes-gala-des-30-ans"
            >
                Obtenir mes billets !
            </x-button.gold>
        </div>
    </div>
</div>
