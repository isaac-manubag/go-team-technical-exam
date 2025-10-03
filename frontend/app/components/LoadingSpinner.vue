<template>
  <div
    class="inline-block border-2 rounded-full animate-spin border-gray-200 border-t-black"
    :class="sizeClass"
  ></div>
</template>

<script setup lang="ts">
interface Props {
  size?: "xs" | "sm" | "md" | "lg";
}

const props = withDefaults(defineProps<Props>(), {
  size: "md",
});

const sizeClass = computed(() => {
  const sizes = {
    xs: "w-3 h-3 border-2",
    sm: "w-4 h-4 border-2",
    md: "w-5 h-5 border-2",
    lg: "w-8 h-8 border-4",
  };
  return sizes[props.size];
});
</script>
