<template>
    <div v-if="totalPagesNum > 1" class="w-full flex justify-center py-5 bg-white z-10"
        :class="{ 'sticky bottom-0': sticky }">
        <div class="flex items-center gap-1 sm:gap-2">
            <button @click="goToPage(currentPageNum - 1)" :disabled="currentPageNum === 1 || disabled"
                class="w-7 h-7 flex items-center justify-center rounded-md border border-gray-300 bg-white text-gray-700 disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-100 text-xl">
                ←
            </button>

            <button @click="goToPage(1)" :disabled="disabled"
                class="text-[12px] w-7 h-7 flex items-center justify-center rounded-md border disabled:opacity-50" :class="[
                    currentPageNum === 1 ? 'bg-blue-500' : 'bg-white',
                    currentPageNum === 1 ? 'border-blue-500' : 'border-gray-300',
                    currentPageNum === 1 ? 'text-white' : 'text-gray-700',
                    currentPageNum === 1 ? 'hover:bg-blue-600' : 'hover:bg-gray-100'
                ]">
                1
            </button>

            <span v-if="showLeftDots" class="w-7 h-7 flex items-center justify-center text-gray-500">...</span>

            <button v-for="page in prevPages" :key="page" @click="goToPage(page)" :disabled="disabled"
                class="text-[12px] w-7 h-7 flex items-center justify-center rounded-md border border-gray-300 bg-white text-gray-700 disabled:opacity-50 hover:bg-gray-100"
                :class="{ 'bg-blue-500 border-blue-500 text-white hover:bg-blue-600': currentPageNum === page }">
                {{ page }}
            </button>

            <button v-if="currentPageNum > 1 && currentPageNum < totalPagesNum" @click="goToPage(currentPageNum)"
                :disabled="disabled"
                class="text-[12px] w-7 h-7 flex items-center justify-center rounded-md border border-blue-500 bg-blue-500 text-white hover:bg-blue-600">
                {{ currentPageNum }}
            </button>

            <button v-for="page in nextPages" :key="page" @click="goToPage(page)" :disabled="disabled"
                class="text-[12px] w-7 h-7 flex items-center justify-center rounded-md border border-gray-300 bg-white text-gray-700 disabled:opacity-50 hover:bg-gray-100"
                :class="{ 'bg-blue-500 border-blue-500 text-white hover:bg-blue-600': currentPageNum === page }">
                {{ page }}
            </button>

            <span v-if="showRightDots" class="w-7 h-7 flex items-center justify-center text-gray-500">...</span>

            <button v-if="totalPagesNum > 1" @click="goToPage(totalPagesNum)" :disabled="disabled"
                class="text-[12px] w-7 h-7 flex items-center justify-center rounded-md border disabled:opacity-50" :class="[
                    currentPageNum === totalPages ? 'bg-blue-500' : 'bg-white',
                    currentPageNum === totalPages ? 'border-blue-500' : 'border-gray-300',
                    currentPageNum === totalPages ? 'text-white' : 'text-gray-700',
                    currentPageNum === totalPages ? 'hover:bg-blue-600' : 'hover:bg-gray-100'
                ]">
                {{ totalPagesNum }}
            </button>

            <button @click="goToPage(currentPageNum + 1)" :disabled="currentPageNum === totalPagesNum || disabled"
                class="w-7 h-7 flex items-center justify-center rounded-md border border-gray-300 bg-white text-gray-700 disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-100 text-xl">
                →
            </button>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    currentPage: { type: [Number, String], required: true },
    totalPages: { type: [Number, String], required: true },
    disabled: { type: Boolean, default: false },
    sticky: { type: Boolean, default: false }
});

const emit = defineEmits(['page-change']);

const currentPageNum = computed(() => Number(props.currentPage));
const totalPagesNum = computed(() => Number(props.totalPages));

const prevPages = computed(() => {
    const pages = [];
    for (let i = Math.max(2, currentPageNum.value - 2); i < currentPageNum.value; i++) {
        if (i < totalPagesNum.value) pages.push(i);
    }
    return pages;
});

const nextPages = computed(() => {
    const pages = [];
    for (let i = currentPageNum.value + 1; i <= Math.min(totalPagesNum.value - 1, currentPageNum.value + 2); i++) {
        pages.push(i);
    }
    return pages;
});

const showLeftDots = computed(() => {
    if (totalPagesNum.value <= 5) return false;
    return currentPageNum.value > 3;
});

const showRightDots = computed(() => {
    if (totalPagesNum.value <= 5) return false;
    return currentPageNum.value < totalPagesNum.value - 2;
});

const goToPage = (page) => {
    const pageNum = Number(page);
    if (pageNum !== currentPageNum.value && !props.disabled && pageNum >= 1 && pageNum <= totalPagesNum.value) {
        emit('page-change', pageNum);
    }
};
</script>