/**
 * ESLint flat config: @wordpress/scripts defaults, plus the fact that
 * @wordpress/* packages are provided by WordPress at runtime (externals).
 */
const globals = require( 'globals' );
const wpConfig = require( '@wordpress/scripts/config/eslint.config.cjs' );

module.exports = [
	...( Array.isArray( wpConfig ) ? wpConfig : [ wpConfig ] ),
	{
		languageOptions: { globals: { ...globals.browser } },
		rules: {
			'import/no-unresolved': [ 'error', { ignore: [ '^@wordpress/' ] } ],
			'import/no-extraneous-dependencies': 'off',
		},
	},
];
