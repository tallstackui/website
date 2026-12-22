@php
    foreach (apply_prefix($__data) as $key => $value) {
        $$key = $value;
    }
@endphp

<x-layout :$content ai="form/password">
    <x-slot:title>Form Password</x-slot>
    <x-slot:description>
        Form password component. Show or hide password value.
    </x-slot>
    <x-slot:customization>
        <livewire:customization :$customization component="Form\Password" />
    </x-slot>
    <x-section title="Basic Usage">
        <x-preview language="blade" :contents="$basic">
            <x-password value="TallStackUI" />
        </x-preview>
    </x-section>
    <x-section title="Label & Hint">
        <x-preview language="blade" :contents="$labelHint">
            <x-password
                label="Password"
                hint="Insert your best password"
                value="TallStackUI"
            />
        </x-preview>
    </x-section>
    <x-section title="Readonly & Disabled">
        <x-preview language="blade" :contents="$readonlyDisabled">
            <div class="space-y-2">
                <x-password label="Readonly" value="TallStackUI" readonly />
                <x-password label="Disabled" value="TallStackUI" disabled />
            </div>
        </x-preview>
    </x-section>
    <x-section
        title="Required Label Indicator"
        description="An option to display an asterisk indicating that the field is required."
        new
    >
        <x-preview language="blade" :contents="$asterisk">
            <x-password
                label="Password"
                hint="Insert your password"
                value="TallStackUI"
                required
            />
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
    <x-section
        title="Caps Lock Indicator"
        description="An option to control the caps lock indicator."
    >
        <div class="space-y-4">
            <x-preview language="blade" :contents="$capsLock">
                <x-password hint="Activate caps lock to see the indicator." />
            </x-preview>
            <x-warning class="mt-4">
                The caps lock indicator does not work on mobile devices.
            </x-warning>
        </div>
    </x-section>
    <x-section
        title="Format Validator"
        description="An option to visually validate the format of the entered password."
    >
        <div class="space-y-4">
            <x-preview language="blade" :contents="$formatValidator">
                <x-password
                    :rules="['min:8', 'symbols:!@#', 'numbers', 'mixed']"
                />
            </x-preview>
            <p>
                You can also omit the
                <x-block>rules</x-block>
                attribute to use the default rules that come from the
                <x-refer doc="configuration">configuration file.</x-refer>
            </p>
            <x-code
                language="blade"
                :contents="$formatValidatorWithoutRules"
            />
        </div>
    </x-section>
    <x-section title="Password Generator">
        <div class="space-y-4">
            <x-preview language="blade" :contents="$passwordGenerator">
                <x-password generator :rules="['min:5', 'symbols:!@']" />
            </x-preview>
            <p>
                Similar to the format validator, mentioned above, you can also
                omit the
                <x-block>rules</x-block>
                attribute to use the default rules that come from the
                <x-refer doc="configuration">configuration file.</x-refer>
                With this approach all default rules will be applied to the
                password generator, which is better for enforcing a strong
                password.
            </p>
            <x-code
                language="blade"
                :contents="$passwordGeneratorWithoutRules"
            />
        </div>
    </x-section>
    <x-section
        title="Password Generator Reflection"
        new
        description="An option to populate a different field when password is generated."
    >
        <x-preview language="blade" :contents="$passwordGeneratorReflection">
            <div class="space-y-4">
                <x-password label="New password" generator="confirm_password" />
                <x-password
                    label="Confirm new password"
                    id="confirm_password"
                />
            </div>
        </x-preview>
    </x-section>
    <x-section title="Generator Algorithm" disable-copy>
        <div class="space-y-4">
            <p>
                The password generation algorithm was created with advanced
                techniques for generating unique passwords. The algorithm is
                good and functional, but if for some reason you want to change
                it, you can define your own password generation algorithm:
            </p>
            <p>
                You can copy this base code into your application layout and
                make any necessary changes:
            </p>
            <x-code language="blade" :contents="$algorithm" />
            <p>
                In the code above, the variables
                <x-block>mixed</x-block>
                ,
                <x-block>numbers</x-block>
                , and
                <x-block>symbols</x-block>
                are boolean variables that will have their true values when the
                user passes the rule to the component. The
                <x-block>min</x-block>
                is the minimum length selected for the password.
            </p>
        </div>
    </x-section>
    <x-section title="Disable Paste Event">
        <div class="space-y-4">
            <x-preview language="blade" :contents="$typingOnly">
                <x-password
                    label="Password"
                    hint="You will not be able to paste a value on this password input"
                    typing-only
                />
            </x-preview>
        </div>
    </x-section>
    <x-section title="Events">
        <div class="space-y-4">
            <x-preview language="blade" :contents="$events">
                <x-password
                    value="TallStackUI"
                    generator
                    :rules="['min:8', 'symbols', 'numbers', 'mixed']"
                    x-on:reveal="alert(`Password Revealed: ${$event.detail.status}`)"
                    x-on:generate="alert(`Password Generated: ${$event.detail.password}`)"
                />
            </x-preview>
            <x-table
                :headers="[
                    ['index' => 'event', 'label' => 'Event'],
                    ['index' => 'detail', 'label' => 'Detail'],
                    ['index' => 'fired', 'label' => 'Fired when'],
                ]"
                :rows="[
                    ['event' => 'reveal', 'detail' => '{ status }', 'fired' => 'Visibility is toggled'],
                    ['event' => 'generate', 'detail' => '{ password }', 'fired' => 'A password is generated'],
                    ['event' => 'paste', 'detail' => '{ password }', 'fired' => 'A password is pasted'],
                ]"
            >
                @interact("column_detail", $row)
                    <x-block>{{ $row["detail"] }}</x-block>
                @endinteract

                @interact("column_event", $row)
                    <x-block>{{ $row["event"] }}</x-block>
                @endinteract
            </x-table>
        </div>
    </x-section>
</x-layout>
