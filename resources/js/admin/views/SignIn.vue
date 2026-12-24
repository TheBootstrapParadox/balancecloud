<script setup lang="ts">
import type { AxiosError } from "axios";

import { ref, nextTick } from "vue";
import { useAuthStore } from '@/admin/store/auth.js';
import { useRouter } from "vue-router";

import api from "@/admin/api.js";

import { Form } from "@primevue/forms";
import Button from "primevue/button";
import Panel from "primevue/panel";
import InputText from "primevue/inputtext";

const authStore = useAuthStore();
const router = useRouter();

const error = ref<{
  title: string | null;
  message: string | null;
  status: number | null;
}>({
  title: null,
  message: null,
  status: null,
});

const form = ref<{
  username: string | null;
  password: string | null;
  rememberme: boolean;
}>({
  username: null,
  password: null,
  rememberme: true,
});

const getMeAndGoToDashboard = async (): Promise<void> => {
  try {
    const { data } = await api.get("me");
    if (!data.roles.find((role) => role.name === "admin" && role.isActive)) {
      error.value = {
        title: "An error occurred",
        message: "You are not authorized to access this application",
        status: 403,
      };
      router.replace("/signout");
      return;
    }
    await authStore.setUser(data);
    console.log('After setUser - isAuthenticated:', authStore.isAuthenticated);
    // Use nextTick to ensure the store state is fully updated before navigation
    await nextTick();
    console.log('Before router.replace - isAuthenticated:', authStore.isAuthenticated);
    await router.replace("/");
  } catch (exception) {
    console.error(exception);
    error.value = {
      title: "An error occurred",
      message: "If you keep seeing this, please contact the administrator.",
      status: 500,
    };
  }
};

const doSignIn = async () => {
  try {
    const response = await api.getToken("password", {
      username: form.value.username,
      password: form.value.password,
    });

    if (!response || response.status !== 200) {
      error.value = {
        title: "Cannot sign in",
        message: "Invalid username or password.",
        status: 401,
      };
      return;
    }

    // The server has set the HttpOnly auth cookie; keep only the session end time (BAL-44).
    authStore.setSession(response.data.expires_in);
    console.log('Before auth/init - isAuthenticated:', authStore.isAuthenticated);

    // Small delay to ensure cookies are set
    await new Promise(resolve => setTimeout(resolve, 100));

    await authStore.init();
    console.log('After auth/init - isAuthenticated:', authStore.isAuthenticated);
    await getMeAndGoToDashboard();
  } catch (exception: unknown) {
    const e = exception as AxiosError<{
        response: {
          status: string;
          statusText: string;
        };
      }>;
    error.value = {
      title: "An unexpected error occurred",
      message: e.response!.statusText,
      status: e.response!.status,
    };
    return;
  }
};

if (authStore.isAuthenticated) {
  getMeAndGoToDashboard();
}
</script>

<template>
  <Panel header="Sign In">
    <Form v-slot="$form" @submit="doSignIn">
      <div class="my-4 flex flex-row gap-4">
        <InputText
          v-model="form.username"
          name="username"
          placeholder="Username"
          fluid
          type="text"
        />
        <InputText
          v-model="form.password"
          name="password"
          placeholder="Password"
          type="password"
          fluid
        />
      </div>
      <Button
        icon="pi pi-sign-in"
        icon-pos="right"
        label="Sign In"
        :loading="false"
        type="submit"
        class="w-full"
      />
    </Form>
    <Panel :header="error.title" v-if="error.title" class="text-red-500">
      <div class="flex-column flex gap-2">
        <p class="text-failure">{{ error.message }} ({{ error.status }})</p>
      </div>
    </Panel>
  </Panel>
</template>

<style lang="scss">
.sign-in-button {
  display: flex;
  align-items: center;

  background-color: var(--primary-color);
}
</style>
