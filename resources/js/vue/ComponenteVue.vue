<template>
    <div class="p-4 bg-blue-100 rounded-lg mt-4">
        <h3 class="text-lg font-bold text-blue-700">✅ Componente Vue</h3>
        <p class="mt-2">Funcionando desde USB</p>
        <p>Contador: {{ contador }}</p>
        <button
            @click="contador++"
            class="mt-2 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600"
        >
            Incrementar
        </button>
    </div>
</template>

<script setup>
import { ref } from 'vue'
const contador = ref(0)
</script>
