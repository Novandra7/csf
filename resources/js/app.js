import 'flowbite';
import Alpine from 'alpinejs';
import catalogSearchPage from './alpine/catalog-search-page';
import searchForm from './alpine/search-form';
import searchModal from './alpine/search-modal';

window.Alpine = Alpine;

Alpine.data('catalogSearchPage', catalogSearchPage);
Alpine.data('searchForm', searchForm);
Alpine.data('searchModal', searchModal);

Alpine.start();
