<script setup>
    import { reactive } from 'vue'

    const props = defineProps({
        schedules: {type: Object, required: true},
    })

    const data = reactive({name: '', surname: '', schedule: ''})
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content

    async function clickSave() {
        const body = new FormData()
        body.append('name', data.name)
        body.append('surname', data.surname)
        body.append('schedule', data.schedule)

        let response = await fetch('/translator/store', {
            headers: {'X-CSRF-Token': csrfToken},
            method: 'POST',
            body,
        })

        response = await response.json()
        if (!response || !response.result) {
            if (response.errors) {
                alert(JSON.stringify(response.errors))
            }
            return
        }
        
        data.name = ''
        data.surname = ''
        data.schedule = ''
    }
</script>

<template>
    <div class="component">
        <div>
            <h1 class="mb-4">Создание переводчика</h1>
            <div>
                <div class="mb-4">
                    <div class="mb-3">
                        <label for="name" class="form-label">Имя:</label>
                        <input id="name" type="text" v-model="data.name" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="surname" class="form-label">Фамилия:</label>
                        <input id="surname" type="text" v-model="data.surname" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="schedule" class="form-label">Расписание:</label>
                        <select id="schedule" v-model="data.schedule" class="form-select">
                            <option v-for="(name, id) in schedules" :value="id">{{ name }}</option>
                        </select>
                    </div>
                </div>
                <button @click="clickSave" class="btn btn-warning">Сохранить</button>
            </div>
        </div>
    </div>
</template>

<style scoped>
    .component {
        margin: 200px 0;
        display: flex;
        justify-content: center;
    }
</style>