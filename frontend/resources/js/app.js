import {createApp} from 'vue';
import TranslatorCreate from './components/TranslatorCreate';
import TranslatorList from './components/TranslatorList';

const app = createApp({});

app
   .component('TranslatorCreate', TranslatorCreate)
   .component('TranslatorList', TranslatorList)
   .mount('#app');   