import Alpine from 'alpinejs'
import Persist from '@alpinejs/persist'
import Focus from '@alpinejs/focus'
import Form from './plugins/form'

window.Alpine = Alpine

Alpine.plugin([Focus, Persist, Form])
Alpine.start()
