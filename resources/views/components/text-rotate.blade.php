@props(['interval' => 2000, 'options' => ['Foo', 'Bar', 'Baz']])

<div
    x-data="{
        current: null,
        get next() { return this.current.nextElementSibling || this.$refs.options.querySelector('span:first-child') },
        get previous() { return this.current.previousElementSibling || this.$refs.options.querySelector('span:last-child') },

        init() {
            this.current = this.$refs.options.querySelector('span:first-child')
            setInterval(() => { this.rotate() }, {{ $interval }})
        },

        rotate() {
            this.current = this.next
        },
    }"
    {{ $attributes->class(['relative overflow-y-hidden']) }}
>
    <div x-ref="options">
        @foreach ($options as $text)
            <span
                class="absolute block leading-tight whitespace-nowrap"
                :class="{
                    '-translate-y-full': $el == previous,
                    'transition-transform duration-300': $el == current || $el == previous,
                    'translate-y-full': $el != current && $el != previous,
                }"
            >
                {{ $text }}
            </span>
        @endforeach
    </div>

    <!-- Ensure height is properly set and prevent layout shift on initialization -->
    <span class="block leading-tight whitespace-nowrap" :class="{ invisible: current }">{{ $options[0] }}</span>
</div>
