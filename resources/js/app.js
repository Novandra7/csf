import 'flowbite';
import Alpine from 'alpinejs';
import adminProductManager from './alpine/admin-product-manager';
import catalogSearchPage from './alpine/catalog-search-page';
import productImageEditor from './alpine/product-image-editor';
import searchForm from './alpine/search-form';
import searchModal from './alpine/search-modal';

window.Alpine = Alpine;

Alpine.data('adminProductManager', adminProductManager);
Alpine.data('catalogSearchPage', catalogSearchPage);
Alpine.data('productImageEditor', productImageEditor);
Alpine.data('searchForm', searchForm);
Alpine.data('searchModal', searchModal);

Alpine.start();
