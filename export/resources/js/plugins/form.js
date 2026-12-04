/**
 * Lightweight Alpine.js form plugin.
 *
 * Drop-in replacement for laravel-precognition-alpine's $form() magic.
 * Provides the same API surface (reactive fields, submit, error handling)
 * without live server-side validation.
 */

/**
 * Laravel reports an array item under its index, such as `attachments.0`,
 * but the field shows the errors of the whole array.
 */
function toFieldName(errorKey) {
    return errorKey.replace(/\.\d+$/, '')
}

function createForm(Alpine, method, url, inputs) {
    const initialInputs = structuredClone(inputs)

    return Alpine.reactive({
        ...initialInputs,

        processing: false,
        errors: {},

        get hasErrors() {
            return Object.keys(this.errors).length > 0
        },

        invalid(fieldName) {
            // The reactive proxy tracks Reflect.has() for each key, but it does not track Object.hasOwn().
            return Reflect.has(this.errors, fieldName)
        },

        validate(fieldName) {
            delete this.errors[fieldName]
        },

        reset() {
            Object.assign(this, structuredClone(initialInputs))
            this.errors = {}
        },

        async submit(formElement) {
            this.processing = true
            this.errors = {}

            try {
                const response = await fetch(url, {
                    method: method.toUpperCase(),
                    headers: { Accept: 'application/json' },
                    body: new FormData(formElement),
                })

                const json = await response.json()

                if (response.status === 422 && json.errors) {
                    const flatErrors = {}
                    for (const [errorKey, messages] of Object.entries(json.errors)) {
                        flatErrors[toFieldName(errorKey)] ??= Array.isArray(messages)
                            ? messages[0]
                            : messages
                    }
                    this.errors = flatErrors
                    throw { response, errors: flatErrors }
                }

                if (!response.ok) {
                    throw { response, data: json }
                }

                return { data: json }
            } finally {
                this.processing = false
            }
        },
    })
}

export default function formPlugin(Alpine) {
    const formMagic = (method, url, inputs) => createForm(Alpine, method, url, inputs)

    Alpine.magic('form', () => formMagic)
}
