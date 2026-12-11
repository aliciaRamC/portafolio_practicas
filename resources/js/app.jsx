import './bootstrap';

// Vue
import { createApp as createVueApp } from 'vue';
import ComponenteVue from './vue/ComponenteVue.vue';

if (document.getElementById('app-vue')) {
    createVueApp({
        components: { ComponenteVue }
    }).mount('#app-vue');
}

// React
import { createRoot } from 'react-dom/client';
import ComponenteReact from './react/ComponenteReact';

if (document.getElementById('app-react')) {
    createRoot(document.getElementById('app-react'))
        .render(<ComponenteReact />);
}
