<template>
    <Loader :visible="isLoading" />

    <div class="relative w-full min-h-screen px-[9px]">
        <div class="relative w-full">
            <div>
                <Title class="mb-[15px]">Подключить Яндекс</Title>
                <p class="mb-[9px] text-[14px] text-[#6C757D] leading-[20px] tracking-[0.2px]">
                    Укажите ссылку на Яндекс, пример <span
                        class="text-[#788397]">https://yandex.ru/maps/org/samoye_populyarnoye_kafe/1010501395/reviews/</span>
                </p>
                <form @submit.prevent="handleSave" class="w-[480px]">
                    <div class="mb-[18px]">
                        <Input v-model="yandexLink" placeholder="https://yandex.ru" :error="!!errorMessage" />
                        <Transition enter-active-class="transition duration-300 ease-out"
                            enter-from-class="opacity-0 -translate-y-2" enter-to-class="opacity-100 translate-y-0"
                            leave-active-class="transition duration-200 ease-in"
                            leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-2">
                            <p v-if="successMessage" class="text-green-700 text-sm">
                                {{ successMessage }}
                            </p>
                        </Transition>
                        <Transition enter-active-class="transition duration-300 ease-out"
                            enter-from-class="opacity-0 -translate-y-2" enter-to-class="opacity-100 translate-y-0"
                            leave-active-class="transition duration-200 ease-in"
                            leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-2">
                            <p v-if="errorMessage" class="text-red-500 text-sm">
                                {{ errorMessage }}
                            </p>
                        </Transition>
                    </div>
                    <Button type="submit" text="Сохранить" :disabled="!yandexLink || isLoading" />
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, Transition } from 'vue'
import Input from '@/Components/UI/Input.vue'
import Button from '@/Components/UI/Button.vue'
import Title from '@/Components/UI/Title.vue'
import Loader from '@/Components/UI/Loader.vue'

const yandexLink = ref('')
const isLoading = ref(false)
const errorMessage = ref('')
const successMessage = ref('')

onMounted(async () => {
    try {
        isLoading.value = true
        const response = await axios.get('/api/link')

        if (response.data && response.data.link) {
            yandexLink.value = response.data.link
            console.log('Загружена сохраненная ссылка:', response.data.link)
        }
    } catch (error) {
        console.error('Ошибка загрузки сохраненной ссылки:', error)
    } finally {
        isLoading.value = false
    }
})

const handleSave = async () => {
    errorMessage.value = ''

    if (!yandexLink.value) {
        errorMessage.value = 'Введите ссылку'
        return
    }

    if (!yandexLink.value.includes('yandex') && !yandexLink.value.includes('ya.ru')) {
        errorMessage.value = 'Введите ссылку на Яндекс'
        return
    }

    isLoading.value = true

    try {
        await axios.post('/api/link', {
            link: yandexLink.value
        })

        successMessage.value = 'Ссылка успешно сохранена'
        setTimeout(() => { successMessage.value = '' }, 3000)
    } catch (error) {
        console.error('Ошибка сохранения:', error)
        errorMessage.value = 'Ошибка при сохранении'
    } finally {
        isLoading.value = false
    }
}
</script>