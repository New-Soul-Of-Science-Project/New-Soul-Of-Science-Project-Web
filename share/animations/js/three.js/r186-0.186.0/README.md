# three.js r186 (`0.186.0`), self-hosted

3D graphics library (MIT, see `LICENSE`), copied from the npm package
`three@0.186.0`. Used by the animations under `share/animations/`.

- `three.module.js`, `three.core.js`
- `examples/jsm/controls/OrbitControls.js` — **changed**: imports
  `'../../../three.module.js'` instead of the bare name `'three'`
- `examples/jsm/libs/lil-gui.module.min.js`
- `examples/jsm/lines/` (`Line2`, `LineGeometry`, `LineMaterial`,
  `LineSegments2`, `LineSegmentsGeometry`) — `LineMaterial`, `LineSegments2` and
  `LineSegmentsGeometry` are **changed** the same way as `OrbitControls.js`

Imports use real relative paths on purpose: the Wayback Machine rewrites
bare module names ("import maps") into non-existing URLs, which leaves an
archived animation black.

Source: https://github.com/mrdoob/three.js
