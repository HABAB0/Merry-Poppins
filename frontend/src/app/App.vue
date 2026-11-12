<script setup lang="ts">
import {RouterView} from 'vue-router'
import {DefaultLayout} from "@/app/layouts";
</script>

<template>
  <div id="modals" />
  <default-layout>
    <router-view />
  </default-layout>
</template>
