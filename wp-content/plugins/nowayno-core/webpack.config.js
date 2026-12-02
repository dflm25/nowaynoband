/**
 * Extends @wordpress/scripts: blocks are discovered from src/{block}/block.json;
 * the editor sidebar script (src/editor) is not a block, so it's added here.
 */
const path = require( 'path' );
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

const [ scriptConfig, moduleConfig ] = Array.isArray( defaultConfig )
	? defaultConfig
	: [ defaultConfig ];

const withEditorEntry = {
	...scriptConfig,
	entry: async () => {
		const blockEntries =
			typeof scriptConfig.entry === 'function'
				? await scriptConfig.entry()
				: scriptConfig.entry;
		return {
			...blockEntries,
			'editor/index': path.resolve( __dirname, 'src/editor/index.js' ),
		};
	},
};

module.exports = moduleConfig ? [ withEditorEntry, moduleConfig ] : withEditorEntry;
