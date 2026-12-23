# VRED Map 1.1.0

A standalone, lightweight Elementor widget using bundled Leaflet 1.9.4 and OpenStreetMap raster tiles. It has no VRED Elements, WooCommerce, Google Maps, CARTO, geocoder, API key, remote updater or site-wide settings dependency.

## Install

1. Install and activate Elementor.
2. Upload the VRED Map ZIP in WordPress > Plugins > Add New > Upload Plugin.
3. Add **VRED Map** to an Elementor page. Enter coordinates, zoom, height, map appearance, optional custom marker image and link. The default pin bounces. Height and pin size are responsive.
4. Save as a draft and check desktop, tablet and mobile previews. When replacing an existing map, remove the old Google Maps widget rather than hiding it.
5. The widget only requests tiles when the map approaches the viewport; in the editor it initializes immediately. Pin animation is disabled for visitors who prefer reduced motion. A direct OpenStreetMap link remains if tiles cannot load.

## Map appearance

Choose Default, Grayscale, Soft, Dark, Contrast, Muted, Warm, Cool, Sepia or Blueprint. These use the same CSS filters as VRED Elements, applied only to OpenStreetMap tiles; the pin and controls keep their original colors. Existing maps retain the default appearance.

## Map provider and privacy

OpenStreetMap's public tile service is best-effort, not an SLA. Visible attribution is retained. The official policy is https://operations.osmfoundation.org/policies/tiles/ . Browser requests go to tile.openstreetmap.org when the map loads; review any applicable cookie/privacy setup for external map services. Normal browser caching applies; no prefetch or geocoding.

Lead users to the place through a configured link if they need turn-by-turn directions. This widget does not ship Google Street View or Google map modes.

## Dependencies

Leaflet 1.9.4 is bundled unmodified. Its BSD license is in assets/vendor/leaflet/LICENSE.
