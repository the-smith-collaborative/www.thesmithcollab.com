module.exports = {
  plugins: [
    // Resolves every @import in assets/css/main.css, inlining the token/theme
    // modules into one file — this is the step that actually turns the
    // modular source into something production-safe to link.
    require('postcss-import'),

    // Adds vendor prefixes and enables modern CSS syntax (e.g. nesting)
    // with a browser-support fallback, in case that gets used later.
    require('postcss-preset-env')({ stage: 2 }),

    // Minifies the bundled output. Only runs for the production build —
    // swap NODE_ENV check below if a non-minified dist file is ever
    // wanted for debugging.
    process.env.NODE_ENV !== 'development' && require('cssnano')({
      preset: 'default'
    })
  ].filter(Boolean)
};
