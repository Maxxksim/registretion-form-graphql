<script setup>
import Container from '@/components/Container.vue'
import Map from '@/components/Map.vue'
</script>

<template>
  <section>
    <Container class="flex flex-col items-center">
      <Map></Map>
      <slot></slot>
    </Container>
  </section>
</template>
