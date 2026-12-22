<script setup>
import MessageError from "@/components/MessageError.vue";
</script>
<template>
  <div class="max-w-[1600px] w-full mx-auto px-4">
    <MessageError></MessageError>
    <slot></slot>
  </div>
</template>
