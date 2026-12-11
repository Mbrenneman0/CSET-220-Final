
<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes/auth';
import { store } from '@/routes/register';
import { ref, watch } from 'vue';

defineProps<{
    passwordRules?: string;
}>();

defineOptions({
    layout: {
        title: 'Create an account',
        description: 'Enter your details below to create your account',
    },
});

const role = ref('');

const familyCode = ref('');

const generatingFamilyCode = ref(false);
const familyCodeError = ref('');

watch(role, async (selectedRole) => {
    familyCodeError.value = '';

    if (selectedRole !== 'patient' || familyCode.value) {
        return;
    }

    generatingFamilyCode.value = true;

    try {
        const response = await fetch('/auth/family-code', {
            headers: { Accept: 'application/json' },
        });

        if (!response.ok) {
            throw new Error('Family code request failed.');
        }

        const data: { family_code: string } = await response.json();
        familyCode.value = data.family_code;
    } catch {
        familyCodeError.value = 'Could not generate a family code. Please try selecting Patient again.';
    } finally {
        generatingFamilyCode.value = false;
    }
});

</script>

<template>
    <Head title="Register" />

    <h1>Register</h1>

    <Form
        v-bind="store.form()"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-6">

            <div class="grid gap-2">
                <Label for="first_name">First Name</Label>
                <Input
                    id="first_name"
                    type="text"
                    name="first_name"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="given-name"
                    placeholder="First name"
                />
                <InputError :message="errors.first_name" />
            </div>

            <div class="grid gap-2">
                <Label for="last_name">Last Name</Label>
                <Input
                    id="last_name"
                    type="text"
                    name="last_name"
                    required
                    :tabindex="2"
                    autocomplete="family-name"
                    placeholder="Last name"
                />
                <InputError :message="errors.last_name" />
            </div>

            <div class="grid gap-2">
                <Label for="email">Email address</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    required
                    :tabindex="3"
                    autocomplete="email"
                    placeholder="email@example.com"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <Label for="phone_number">Phone Number</Label>
                <Input
                    id="phone_number"
                    type="tel"
                    name="phone_number"
                    required
                    :tabindex="4"
                    autocomplete="tel"
                    placeholder="Phone number"
                />
                <InputError :message="errors.phone_number" />
            </div>

            <div class="grid gap-2">
                <Label for="DOB">Date of Birth</Label>
                <Input
                    id="DOB"
                    type="date"
                    name="DOB"
                    required
                    :tabindex="5"
                />
                <InputError :message="errors.DOB" />
            </div>

            <div class="grid gap-2">
                <Label for="role">Role</Label>
                <select id="role" name="role" v-model="role" :tabindex="6" required>
                    <option value="" disabled>Select a role</option>
                    <option value="patient">Patient</option>
                    <option value="family_member">Family member</option>
                    <option value="caregiver">Caregiver</option>
                    <option value="doctor">Doctor</option>
                    <option value="supervisor">Supervisor</option>
                </select>
                <InputError :message="errors.role" />
            </div>

            <div v-if="role === 'patient'" class="grid gap-6">
                <div class="grid gap-2">
                    <Label for="family_code">Family code (View Only)</Label>
                    <Input
                        id="family_code"
                        name="family_code"
                        type="text"
                        v-model="familyCode"
                        readonly
                    />
                    <p v-if="generatingFamilyCode">Generating family code…</p>
                    <p v-if="familyCodeError">{{ familyCodeError }}</p>
                    <InputError :message="errors.family_code" />
                </div>

                <div class="grid gap-2">
                    <Label for="emergency_contact">Emergency contact</Label>
                    <Input
                        id="emergency_contact"
                        name="emergency_contact"
                        type="text"
                        required
                        placeholder="Emergency contact name"
                    />
                    <InputError :message="errors.emergency_contact" />
                </div>

                <div class="grid gap-2">
                    <Label for="emergency_phone">Emergency contact phone</Label>
                    <Input
                        id="emergency_phone"
                        name="emergency_phone"
                        type="tel"
                        required
                        placeholder="Emergency contact phone"
                    />
                    <InputError :message="errors.emergency_phone" />
                </div>

                <div class="grid gap-2">
                    <Label for="emergency_relation">Relation to emergency contact</Label>
                    <select
                        id="emergency_relation"
                        name="emergency_relation"
                        required
                    >
                        <option value="" disabled selected>Select a relation</option>
                        <option value="mother">Mother</option>
                        <option value="father">Father</option>
                        <option value="sister">Sister</option>
                        <option value="brother">Brother</option>
                        <option value="son">Son</option>
                        <option value="daughter">Daughter</option>
                        <option value="grandson">Grandson</option>
                        <option value="granddaughter">Granddaughter</option>
                        <option value="friend">Friend</option>
                        <option value="other">Other</option>
                    </select>
                    <InputError :message="errors.emergency_relation" />
                </div>
            </div>

            <div class="grid gap-2">
                <Label for="password">Password</Label>
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    :tabindex="7"
                    autocomplete="new-password"
                    placeholder="Password"
                    :passwordrules="passwordRules"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">Confirm password</Label>
                <PasswordInput
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    :tabindex="8"
                    autocomplete="new-password"
                    placeholder="Confirm password"
                    :passwordrules="passwordRules"
                />
                <InputError :message="errors.password_confirmation" />
            </div>

            <Button
                type="submit"
                class="mt-2 w-full"
                :tabindex="9"
                :disabled="processing || (role === 'patient' && (!familyCode || generatingFamilyCode))"
                data-test="register-user-button"
            >
                <Spinner v-if="processing" />
                Create account
            </Button>

        </div>

        <div class="text-center text-sm text-muted-foreground">
            Already have an account?
            <TextLink
                :href="login()"
                :tabindex="10"
            >
                Log in
            </TextLink>
        </div>
    </Form>
</template>
