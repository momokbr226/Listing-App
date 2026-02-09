<template>


  <header class="sticky top-0 z-50 w-full border-b bg-white shadow-sm">
    <div class="container mx-auto px-4 py-4">
      <div class="flex items-center justify-between gap-4">
        <!-- Logo -->
        <div class="flex items-center gap-2">
          <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-600">
            <Monitor class="h-6 w-6 text-white" />
          </div>
          <div>
            <h1 class="text-xl font-bold text-gray-900">TechStore</h1>
            <p class="text-xs text-gray-500">Votre expert informatique</p>
          </div>
        </div>

        <!-- Barre de recherche -->
        <div class="hidden flex-1 max-w-xl md:flex">
          <div class="relative w-full">
            <Search class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" />
            <input
              type="text"
              placeholder="Rechercher un produit..."
              @input="handleSearchChange"
              class="w-full rounded-lg border border-gray-300 py-2.5 pl-10 pr-4 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            />
          </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-2">
          <Button variant="ghost" size="icon" class="hidden md:flex">
            <User class="h-5 w-5" />
          </Button>

          <Button
            variant="ghost"
            size="icon"
            class="relative"
            @click="$emit('cartClick')"
          >
            <ShoppingCart class="h-5 w-5" />
            <span v-if="cartItemsCount > 0" class="absolute -right-1 -top-1 flex h-5 w-5 items-center justify-center rounded-full bg-red-600 text-xs font-bold text-white">
              {{ cartItemsCount }}
            </span>
          </Button>

          <Button variant="ghost" size="icon" class="md:hidden">
            <Menu class="h-5 w-5" />
          </Button>
        </div>
      </div>

      <!-- Barre de recherche mobile -->
      <div class="mt-3 md:hidden">
        <div class="relative w-full">
          <Search class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" />
          <input
            type="text"
            placeholder="Rechercher..."
            @input="handleSearchChange"
            class="w-full rounded-lg border border-gray-300 py-2 pl-10 pr-4 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
          />
        </div>
      </div>
    </div>


  </header>



</template>

<script setup>
//import { ShoppingCart, Search, Menu, User, Monitor } from 'lucide-vue-next'
//import Button from '@/app/components/ui/button.vue'

defineProps({
  cartItemsCount: {
    type: Number,
    required: true
  }
})

const emit = defineEmits(['cartClick', 'searchChange'])

const handleSearchChange = (event) => {
  const value = event.target.value
  emit('searchChange', value)
}
</script>
