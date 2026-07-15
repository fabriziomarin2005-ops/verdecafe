import { ref, watch, computed } from 'vue';

// Carga el carrito desde la memoria del navegador si existe, o empieza un arreglo vacío
const cart = ref(JSON.parse(localStorage.getItem('verdecafe_cart')) || []);

// Guarda automáticamente los datos en el navegador cada que el arreglo cambia
watch(cart, (newCart) => {
    localStorage.setItem('verdecafe_cart', JSON.stringify(newCart));
}, { deep: true });

export function useCart() {

    const agregarAlCarrito = (producto) => {
        const itemExistente = cart.value.find(item => item.id === producto.id);

        if (itemExistente) {
            itemExistente.cantidad++;
        } else {
            cart.value.push({ ...producto, cantidad: 1 });
        }
    };

    const removerDelCarrito = (productoId) => {
        cart.value = cart.value.filter(item => item.id !== productoId);
    };

    const totalArticulos = computed(() => {
        return cart.value.reduce((total, item) => total + item.cantidad, 0);
    });

    const totalPrecio = computed(() => {
        return cart.value.reduce((total, item) => total + (item.price * item.cantidad), 0);
    });

    return {
        cart,
        agregarAlCarrito,
        removerDelCarrito,
        totalArticulos,
        totalPrecio
    };
}
