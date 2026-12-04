<section id="newsletter" aria-label="Newsletter">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="md:rounded-5xl relative -mx-4 overflow-hidden bg-blue-900/20 px-4 py-20 sm:-mx-6 sm:px-6 md:mx-0 md:px-16 xl:px-24 xl:py-36">
            <x-sparkles-top-left class="absolute right-0 bottom-0 translate-x-[8%] translate-y-[6%] -scale-100 blur-sm" />
            <div class="relative mx-auto grid max-w-2xl grid-cols-1 gap-x-32 gap-y-14 xl:max-w-none xl:grid-cols-2">
                <div>
                    <p class="font-display text-4xl font-medium tracking-tighter text-white sm:text-5xl">
                        Restez informés
                    </p>
                    <p class="mt-4 text-lg tracking-tight text-white">
                        Recevez les actualités de l'AGEPAC et soyez les premiers informés de nos prochains évènements.
                    </p>
                </div>
                <form
                    action="https://agepac.mailcoach.app/subscribe/{{ config('services.mailcoach.list-key') }}"
                    method="post"
                >
                    <input type="hidden" name="tags" value="origin:landing-page" />

                    <h3 class="text-lg font-semibold tracking-tight text-white">
                        Abonnez-vous à notre newsletter
                        <span aria-hidden="true">↓</span>
                    </h3>
                    <div class="shadow-universe/5 focus-within:ring-universe mt-5 flex overflow-hidden rounded-3xl bg-white py-2.5 pr-2.5 shadow-xl focus-within:ring-2">
                        <input
                            type="email"
                            name="email"
                            required
                            placeholder="Adresse email"
                            aria-label="Adresse email"
                            class="-my-2.5 flex-auto bg-transparent pr-2.5 pl-6 text-base text-slate-900 placeholder:text-slate-400 focus:outline-none"
                        />
                        <button
                            class="bg-universe focus-visible:outline-universe inline-flex justify-center rounded-2xl p-4 text-base font-semibold text-white hover:brightness-200 focus:outline-none focus-visible:outline-2 focus-visible:outline-offset-2 active:text-white/70"
                            type="submit"
                        >
                            <span class="sr-only sm:not-sr-only">Je m'abonne !</span>
                            <span class="sm:hidden">
                                <svg aria-hidden="true" viewBox="0 0 24 24" class="h-6 w-6">
                                    <path d="m14 7 5 5-5 5M19 12H5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </button>
                    </div>
                    <p class="mt-4 pl-3 text-sm text-gray-200">Promis, on ne vous spammera pas !</p>
                </form>
            </div>
        </div>
    </div>
</section>
