import { createChange, createReorder, createRovingFocus, definePrimitive } from '@ui-sdk/core'
import { createParts, wrappedButton } from '@ui-sdk/web'

// The web adapter renders no lists, so the list moves its own items. It never moves the item that
// is moving: that would blur it and break its pointer capture during a drag.
function placeItems(list, order, movingKey) {
    const items = new Map(Array.from(list.children, item => [item.getAttribute('value'), item]))
    const moving = items.get(movingKey)
    let cursor = list.firstElementChild

    for (const key of order) {
        const item = items.get(key)

        if (item === moving || item === cursor) {
            cursor = item.nextElementSibling
        } else if (cursor) {
            cursor.before(item)
        } else {
            list.append(item)
        }
    }
}

const ranking = definePrimitive({
    name: 'ranking',
    options: { onValueChange: 'callback' },
    state: () => ({ value: [], focused: null, selected: null, moving: null }),
    api: context => {
        const change = createChange(context)
        const roving = createRovingFocus(context, { slot: 'item', key: 'focused' })
        const reorder = createReorder(context, {
            slot: 'item',
            key: 'value',
            draft: 'moving',
            set: (value, details) => change('value', value, details),
        })

        const targetIndex = (state, direction) => {
            const order = reorder.order(state)
            const index = order.indexOf(state.selected)
            const target = index + (direction === 'up' ? -1 : 1)

            return index !== -1 && target >= 0 && target < order.length ? target : -1
        }

        return {
            roving,
            reorder,
            canMoveSelected: (state, direction) => targetIndex(state, direction) !== -1,
            start(order) {
                context.store.set({ value: order })
            },
            reset(order) {
                context.store.set({ selected: null })
                change('value', order, { reason: 'reset' })
            },
            // Roving focus gives the first item the tab stop before the user picks one, so selection waits for real focus.
            select(key) {
                context.store.set({ selected: key })
            },
            moveSelected(direction) {
                const state = context.store.get()
                const index = targetIndex(state, direction)

                return index !== -1 && reorder.move(state.selected, index)
            },
            move: (key, index) => reorder.move(key, index),
        }
    },
    slots: slot => ({
        root: slot({}),
        list: slot({
            role: 'listbox',
            keys: { none: 'Each option handles the arrows, Home, End, Space and Enter.' },
            // Like the ui-sdk listbox, the list takes focus from a label or the error summary only to pass it to its tab stop.
            attrs: () => ({ 'aria-roledescription': 'sortable list', tabindex: '-1' }),
            on: {
                focusin: (event, { el: element, api }) =>
                    event.target === element && api.roving.focus(),
            },
            bind: (element, part) => {
                const initialOrder = Array.from(element.children, item =>
                    item.getAttribute('value')
                )
                const form = element.closest('form')
                const reset = () => part.api.reset(initialOrder)

                part.api.start(initialOrder)
                form?.addEventListener('reset', reset)

                const unsubscribe = part.store.subscribe(() => {
                    const state = part.store.get()

                    placeItems(element, part.api.reorder.order(state), state.moving?.key)
                })

                return () => {
                    form?.removeEventListener('reset', reset)
                    unsubscribe()
                }
            },
        }),
        item: slot({
            props: { value: 'key' },
            role: 'option',
            focus: 'roving',
            press: { none: 'A click focuses the option, which selects it.' },
            attrs: (state, part) => ({
                'aria-roledescription': 'sortable item',
                'aria-selected': String(state.selected === part.key),
                tabindex: part.api.roving.tabIndex(state, part),
                'data-grabbed': part.api.reorder.moving(state, part.key) ? '' : undefined,
                'data-dragging': part.api.reorder.dragging(state, part.key) ? '' : undefined,
            }),
            on: {
                focus: (event, { api, key }) => api.select(key),
                keydown: (event, { el: element, api, key }) =>
                    api.reorder.keydown(event, key) || api.roving.keydown(event, element),
            },
            bind: (element, part) => {
                const cleanups = [
                    part.api.roving.bind(element, part),
                    part.api.reorder.bind(element, part),
                ]

                return () => {
                    for (const cleanup of cleanups) {
                        cleanup()
                    }
                }
            },
        }),
        handle: slot({
            props: { value: { kind: 'key', from: 'item', required: true } },
            on: {
                pointerdown: (event, { api, key }) => api.reorder.pointerdown(event, key),
            },
        }),
        // An option's children are presentational, so a focusable Top fails axe nested-interactive. Top is a hidden pointer
        // shortcut, and the keyboard picks the item up and presses Home.
        top: slot({
            props: { value: { kind: 'key', from: 'item', required: true } },
            on: {
                click: (event, { api, key }) => {
                    api.move(key, 0)
                    api.roving.focus(key)
                },
            },
            attrs: (state, { api, key }) => ({
                'aria-hidden': 'true',
                'data-disabled': api.reorder.order(state)[0] === key ? '' : undefined,
            }),
        }),
        move: slot({
            props: { value: 'string' },
            role: 'button',
            focus: 'native',
            press: ({ api, key }) => api.moveSelected(key),
            attrs: (state, { api, key }) => ({
                'aria-disabled': String(!api.canMoveSelected(state, key)),
            }),
        }),
    }),
    agent: { actions: ['move'] },
})

createParts(ranking, {
    root: { tag: 'ui-ranking', display: 'block' },
    list: { tag: 'ui-ranking-list', display: 'block' },
    item: { tag: 'ui-ranking-item', display: 'block' },
    handle: { tag: 'ui-ranking-handle', display: 'block' },
    top: { tag: 'ui-ranking-top', display: 'inline-flex' },
    move: { tag: 'ui-ranking-move', target: wrappedButton, display: 'contents' },
})
