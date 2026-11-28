import 'flowbite';
import Alpine from 'alpinejs';
import catalogSearchPage from './alpine/catalog-search-page';
import priceRangeFilter from './alpine/price-range-filter';
import searchForm from './alpine/search-form';
import wishlistToggle from './alpine/wishlist-toggle';

window.Alpine = Alpine;

Alpine.data('catalogSearchPage', catalogSearchPage);
Alpine.data('priceRangeFilter', priceRangeFilter);
Alpine.data('searchForm', searchForm);
Alpine.data('wishlistToggle', wishlistToggle);

Alpine.start();
