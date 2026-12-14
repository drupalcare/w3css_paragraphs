# W3CSS Paragraphs

W3CSS Paragraphs provides a suite of paragraph types made with the W3.CSS
front-end framework. It combines W3.CSS with the Paragraphs module, so content
editors can build layouts and structured pages without writing code.

With W3CSS Paragraphs you can build features like slideshows, accordions, hero
banners, image overlays, parallax sections, 3D carousels, modals, tabs
(horizontal or vertical), 3D flip boxes, and one, two and three column layouts
in minutes.

The main module has the two basic paragraph types, Simple (a title, text and a
link) and Image. Each other paragraph type is in its own sub-module. All images
use the Media module.

- Documentation:
  [docs.flashwebcenter.com/w3css-paragraphs](https://docs.flashwebcenter.com/w3css-paragraphs)
- Demo of every component:
  [w3css.flashwebcenter.com/w3css-paragraphs](https://w3css.flashwebcenter.com/w3css-paragraphs)
- Project page:
  [drupal.org/project/w3css_paragraphs](https://www.drupal.org/project/w3css_paragraphs)
- Issue queue:
  [drupal.org/project/issues/w3css_paragraphs](https://www.drupal.org/project/issues/w3css_paragraphs)


## Table of contents

- Requirements
- Recommended modules
- Installation
- Configuration
- Paragraph types
- Features
- Credits


## Requirements

This module requires the following modules:

- [Paragraphs](https://www.drupal.org/project/paragraphs)
- [Entity Reference Revisions](https://www.drupal.org/project/entity_reference_revisions)
- [Field Group](https://www.drupal.org/project/field_group)

It also needs these core modules: Block, Field, File, Filter, Image, Link,
Media, Media Library, Options, Text, User and Views.

Built for W3CSS Theme 3.x; works on other themes. It does not work with
W3CSS Theme 2.x (the class names changed), and Composer refuses that pairing.


## One copy of W3.CSS

On the W3CSS Theme (3.x) and its sub-themes the theme's W3.CSS library is the
only copy. On any other theme the module loads its own copy, `css/w3-modern.css`
(derived from the theme's library; see `css/W3CSS-SOURCE.md`). The module's CSS
is not in a cascade layer, so it wins over the layers of any theme.
Neither the module nor its sub-modules use jQuery. Their behaviors are named
`Drupal.behaviors.w3cssParagraphs<Name>` and their once() ids
`w3css-paragraphs-<name>`.


## Recommended modules

- [W3CSS Theme](https://www.drupal.org/project/d8w3css) 3.x: the paragraph types
  use W3.CSS classes, and this theme loads the W3.CSS library.


## Installation

Install as you would normally install a contributed Drupal module. For further
information, see
[Installing Drupal Modules](https://www.drupal.org/docs/extending-drupal/installing-drupal-modules).

Then enable the sub-module of each paragraph type you need.


## Configuration

The heading level of paragraph titles is set at Administration > Configuration >
Content authoring > W3CSS Paragraphs, from h2 to h6. The default is h3.
Accordion item headings use the next level down. A theme that targets
`h3.content-title` should target `.content-title` before choosing another level.


## Paragraph types

- W3CSS Paragraphs 3D Carousel (images): [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/3d-carousel), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/3d-carousel)
- W3CSS Paragraphs 3D Carousel (text): [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/3d-carousel), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/3d-carousel)
- W3CSS Paragraphs 3D Flip Box: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/3d-flip-box), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/3d-flip-box)
- W3CSS Paragraphs Accordion: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/accordion-and-accordion-section), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/accordion)
- W3CSS Paragraphs Card: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/card), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/card)
- W3CSS Paragraphs Contact Form: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/webform-and-contact), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/webform-contact). On Drupal 12, add the Contact module first: `composer require drupal/contact` (Drupal 12 removed it from core).
- W3CSS Paragraphs Content Type: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/building-a-page-with-the-w3css-paragraphs-content-type), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs)
- W3CSS Paragraphs Custom Block: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/drupal-block-and-block-content), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/drupal-block-block-content)
- W3CSS Paragraphs Drupal Block: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/drupal-block-and-block-content), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/drupal-block-block-content)
- W3CSS Paragraphs Hero: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/hero-and-hero-full-width), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/hero-hero-full-width)
- W3CSS Paragraphs Hero Full Width: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/hero-and-hero-full-width), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/hero-hero-full-width)
- W3CSS Paragraphs Image: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/simple-image-and-w3css-shared), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/image)
- W3CSS Paragraphs Image Overlay: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/image-overlay), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/image-overlay)
- W3CSS Paragraphs Modal: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/modal), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/modal)
- W3CSS Paragraphs Parallax: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/parallax-and-parallax-section), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/parallax)
- W3CSS Paragraphs Simple: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/simple-image-and-w3css-shared), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/simple)
- W3CSS Paragraphs Slideshow: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/slideshow-and-slideshow-section), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/slideshow)
- W3CSS Paragraphs Tabs (horizontal or vertical): [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/tabs-and-tab-section), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/tabs)
- W3CSS Paragraphs One Column: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/one-two-and-three-columns), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/one-two-three-columns)
- W3CSS Paragraphs Three Columns: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/one-two-and-three-columns), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/one-two-three-columns)
- W3CSS Paragraphs Two Columns: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/one-two-and-three-columns), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/one-two-three-columns)
- W3CSS Paragraphs Quicklinks: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/quicklinks), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/quicklinks)
- W3CSS Paragraphs Responsive Image: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/responsive-image-narrow-and-wide), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/responsive-image-narrow-wide)
- W3CSS Paragraphs Views: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/views), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/views)
- W3CSS Paragraphs Webform: [Documentation](https://docs.flashwebcenter.com/w3css-paragraphs/webform-and-contact), [Demo](https://w3css.flashwebcenter.com/w3css-paragraphs/components/webform-contact)

The Menu paragraph type was removed in 2.0.x. A site that has the W3CSS
Paragraphs Menu module enabled can update as usual: the module stays as an
empty, hidden stub and `drush updb` uninstalls it. Existing Menu paragraphs
and their fields stay in the site's configuration.


## Features

Some paragraph types have more or fewer of these settings.

- Background colors: 30 colors to choose from.
- Background color on hover: 30 colors to choose from.
- Text colors: 30 colors to choose from.
- Text color on hover: 30 colors to choose from.
- Border color: 30 colors to choose from.
- Border color on hover: 30 colors to choose from.
- Background color opacity: after you choose the background color, you can
  choose its opacity: 5%, 10%, 20%, 30%, 40%, 50%, 60%, 70%, 80%, 90% or 95%
  (11 x 30 = 330 colors). The opacity applies to the background color only.
- Width: 30%, 40%, 50%, 60%, 70%, 80%, 90% or 100%.
- Borders: 11 styles to choose from.
- Rounded borders: 6 styles to choose from.
- Margin: 6 styles to choose from.
- Padding: 8 styles to choose from.
- Card: add a 2px or 4px bordered shadow.
- W3CSS classes: one extra field for any W3.CSS classes.


## Credits

The section icons in `icons/` are
[Google Material Symbols](https://fonts.google.com/icons), Apache License 2.0,
GPL-compatible.
