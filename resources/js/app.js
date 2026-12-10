

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('menuCatalog', (menus, categories) => ({
    menus,
    categories: ['Semua', ...categories],
    search: '',
    selectedCategory: 'Semua',

    get filteredMenus() {
        const searchTerm = this.search.toLocaleLowerCase('id-ID');

        return this.menus.filter((menu) => {
            const matchesName = menu.nama_menu.toLocaleLowerCase('id-ID').includes(searchTerm);
            const matchesCategory = this.selectedCategory === 'Semua'
                || menu.kategori === this.selectedCategory;

            return matchesName && matchesCategory;
        });
    },

    formatRupiah(price) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        }).format(price);
    },
}));

Alpine.start();
