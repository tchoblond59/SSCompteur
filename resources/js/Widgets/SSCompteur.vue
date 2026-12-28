<script setup lang="ts">
import { Zap } from '@lucide/vue'
import { useDevice } from '@larahome/sdk'
const item = useDevice()
</script>
<template>
    <div class="my-auto py-5">
      <Zap class="mb-2"/>
      <strong class="text-2xl">{{ item.value == null ? '—' : item.value.toLocaleString('fr-FR') + ' kWh' }}</strong>
      <p class="text-sm">{{ item.description }}</p>
    </div>
</template>
