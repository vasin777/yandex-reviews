<template>
    <div class="bg-white p-6 w-[263px] h-[155px] border border-[#E0E7EC]" :style="{
        boxShadow: '0px 3px 6px 0px #5C656F4D',
        borderRadius: '12px'
    }">
        <div class="flex items-center gap-4 pb-[9px] mb-[16px] border-b-2 border-[#F1F4F7]">
            <span class="text-[40px] leading-[100%] font-[500] text-[#363740]">{{ rating.toFixed(1) }}</span>

            <div class="flex gap-1">
                <span v-for="star in 5" :key="star" class="inline-flex items-center justify-center"
                    :class="star <= Math.round(rating) ? 'text-amber-400' : 'text-gray-300'" v-html="starSvg">
                </span>
            </div>
        </div>

        <div class="text-[12px] leading-[100%] font-[700] text-[#363740]">
            Всего&nbsp;отзывов:&nbsp;{{ formatNumberWithSpaces(totalReviews) }}
        </div>

    </div>
</template>

<script setup>
import { formatNumberWithSpaces } from '@/utils/formatters';


const props = defineProps({
    rating: {
        type: Number,
        required: true,
        validator: (value) => value >= 0 && value <= 5
    },
    totalReviews: {
        type: Number,
        required: true
    }
});

const starSvg = `<svg width="24" height="24" viewBox="0 0 36 34" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M17.1033 2.18574C17.4701 1.43835 18.5299 1.43835 18.8967 2.18574L22.9286 10.3502C23.0767 10.6485 23.3643 10.853 23.6948 10.895L32.7458 12.1366C33.5785 12.2488 33.9107 13.2792 33.302 13.8741L26.7543 20.2629C26.514 20.4974 26.405 20.8364 26.4635 21.1684L28.0307 30.0685C28.166 30.9079 27.2767 31.547 26.5275 31.1497L18.5529 26.9609C18.2585 26.8046 17.9079 26.8046 17.6135 26.9609L9.6389 31.1497C8.88974 31.547 8.00041 30.9079 8.13573 30.0685L9.70292 21.1684C9.76141 20.8364 9.65243 20.4974 9.41211 20.2629L2.86441 13.8741C2.25568 13.2792 2.58794 12.2488 3.42062 12.1366L12.4716 10.895C12.8021 10.853 13.0897 10.6485 13.2378 10.3502L17.1033 2.18574Z" fill="currentColor"/>
</svg>`;

</script>