import '@ui-sdk/web/toast'
import { toast } from '@ui-sdk/web'

// Alpine shows a toast with ui-sdk's API: $toast('Saved'), $toast.success(…), $toast.promise(…).
document.addEventListener('alpine:init', () => {
    Alpine.magic('toast', () => toast)
})
