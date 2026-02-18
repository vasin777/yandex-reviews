<template>
    <a :href="url" target="_blank" rel="noopener noreferrer"
        class="inline-flex gap-[6px] p-[6px] items-center justify-center bg-white border border-[#DCE4EA] rounded-[8px] max-h-[25px] text-[#363740] text-[13px] font-medium no-underline transition-all duration-200 ease hover:bg-[#F5F7FA] hover:border-[#C0D0E0] active:bg-[#E9EEF4] active:translate-y-[1px]">
        <img src="/images/marker.png" alt="marker" class="size-[15px]"><span class="whitespace-nowrap">Яндекс Карты</span>
    </a>
</template>

<script setup>

const props = defineProps({
    url: {
        type: String,
        default: ''
    },
});
</script>