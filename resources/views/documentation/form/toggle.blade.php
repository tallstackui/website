@php
    foreach (apply_prefix($__data) as $key => $value) {
        $$key = $value;
    }
@endphp

<x-layout :$content ai="form/toggle">
    <x-slot:title>Form Toggle</x-slot>
    <x-slot:description>Form toggle component.</x-slot>
    <x-slot:customization>
        <livewire:customization :$customization component="Form\Toggle" />
    </x-slot>
    <x-section title="Basic Usage">
        <x-preview language="blade" :contents="$basic">
            <x-toggle />
        </x-preview>
    </x-section>
    <x-section title="Label">
        <x-preview language="blade" :contents="$label">
            <div class="space-y-2">
                <x-toggle label="Receive Alert" />
                <x-toggle label="Receive Alert" position="left" />
            </div>
        </x-preview>
    </x-section>
    <x-section title="Readonly & Disabled">
        <x-preview language="blade" :contents="$readonlyDisabled">
            <div class="space-y-2">
                <x-toggle label="Readonly" checked readonly />
                <x-toggle label="Disabled" checked disabled />
            </div>
        </x-preview>
    </x-section>
    <x-section
        title="Required Label Indicator"
        description="An option to display an asterisk indicating that the field is required."
        new
    >
        <x-preview language="blade" :contents="$asterisk">
            <div class="space-y-2">
                <x-toggle label="I agree to the terms" required />
                <x-toggle required>
                    <x-slot:label>
                        I agree to the
                        <a href="#">terms and conditions</a>
                    </x-slot>
                </x-toggle>
            </div>
        </x-preview>
        <p class="mt-4">
            See the
            <a
                href="{{ route("documentation", ["form", "input"]) . "#required-label-indicator" }}"
                class="underline"
            >
                Input page
            </a>
            for the other ways to display it.
        </p>
    </x-section>
    <x-section title="Label Slot">
        <x-preview language="blade" :contents="$html">
            <x-toggle>
                <x-slot:label>
                    I agree to the
                    <a href="#">terms and conditions</a>
                </x-slot>
            </x-toggle>
        </x-preview>
    </x-section>
    <x-section title="Label Slot at Left">
        <x-preview language="blade" :contents="$labelLeft">
            <x-toggle>
                <x-slot:label left>
                    I agree to the
                    <a href="#">terms and conditions</a>
                </x-slot>
            </x-toggle>
        </x-preview>
    </x-section>
    <x-section title="Label Alignment">
        <x-preview language="blade" :contents="$alignment">
            <div class="space-y-4">
                <x-toggle>
                    <x-slot:label>
                        Lorem Ipsum is simply dummy text of the printing and
                        typesetting industry. Lorem Ipsum has been the
                        industry's standard dummy text ever since the 1500s,
                        when an unknown printer took a galley of type and
                        scrambled it to make a type specimen book. It has
                        survived not only five centuries, but also the leap into
                        electronic typesetting, remaining essentially unchanged.
                    </x-slot>
                </x-toggle>
                <x-toggle>
                    <x-slot:label start>
                        Lorem Ipsum is simply dummy text of the printing and
                        typesetting industry. Lorem Ipsum has been the
                        industry's standard dummy text ever since the 1500s,
                        when an unknown printer took a galley of type and
                        scrambled it to make a type specimen book. It has
                        survived not only five centuries, but also the leap into
                        electronic typesetting, remaining essentially unchanged.
                    </x-slot>
                </x-toggle>
            </div>
        </x-preview>
    </x-section>
    <x-section title="Size Variations">
        <x-preview language="blade" :contents="$sizes">
            <div class="inline-flex space-x-2">
                <x-toggle xs />
                <x-toggle sm />
                <x-toggle md />
                <x-toggle lg />
            </div>
        </x-preview>
    </x-section>
    <x-section title="Color Variations">
        <x-preview language="blade" :contents="$colors">
            <div class="space-y-2">
                <x-toggle label="Primary" checked />
                <x-toggle color="secondary" label="Secondary" checked />
                <x-toggle color="slate" label="Slate" checked />
                <x-toggle color="gray" label="Gray" checked />
                <x-toggle color="zinc" label="Zinc" checked />
                <x-toggle color="neutral" label="Neutral" checked />
                <x-toggle color="stone" label="Stone" checked />
                <x-toggle color="red" label="Red" checked />
                <x-toggle color="orange" label="Orange" checked />
                <x-toggle color="amber" label="Amber" checked />
                <x-toggle color="yellow" label="Yellow" checked />
                <x-toggle color="lime" label="Lime" checked />
                <x-toggle color="green" label="Green" checked />
                <x-toggle color="emerald" label="Emerald" checked />
                <x-toggle color="teal" label="Teal" checked />
                <x-toggle color="cyan" label="Cyan" checked />
                <x-toggle color="sky" label="Sky" checked />
                <x-toggle color="blue" label="Blue" checked />
                <x-toggle color="indigo" label="Indigo" checked />
                <x-toggle color="violet" label="Violet" checked />
                <x-toggle color="purple" label="Purple" checked />
                <x-toggle color="fuchsia" label="Fuchsia" checked />
                <x-toggle color="pink" label="Pink" checked />
                <x-toggle color="rose" label="Rose" checked />
                <x-toggle color="mauve" label="Mauve" checked />
                <x-toggle color="olive" label="Olive" checked />
                <x-toggle color="mist" label="Mist" checked />
                <x-toggle color="taupe" label="Taupe" checked />
                <x-toggle color="black" label="Black" checked />
            </div>
        </x-preview>
    </x-section>
</x-layout>
