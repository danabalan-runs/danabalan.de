import domReady from '@wordpress/dom-ready';
import { registerBlockStyle } from '@wordpress/blocks';

domReady(() => {
  // Delay pentru Roots/Gutenberg timing issues
  setTimeout(() => {
    registerBlockStyle('core/cover', {
      name: 'db',
      label: 'DB',
    });

    registerBlockStyle('core/group', {
      name: 'db-outline',
      label: 'DB outline',
    });

  }, 100);
});
