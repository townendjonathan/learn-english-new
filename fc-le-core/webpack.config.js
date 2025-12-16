/**
 * Webpack configuration.
 */

class BannerPlugin {
	constructor(options) {
		this.banner = options.banner;
	}

	apply(compiler) {
		compiler.hooks.emit.tapAsync('FileListPlugin', (compilation, callback) => {
			compilation.chunks.forEach(chunk => {
				chunk.files.forEach(filename => {
					const asset = compilation.assets[filename];
					asset._value = this.banner + asset._value; // append banner
				});
			});

			callback();
		});
	}
}

const defaultConfig = require('@wordpress/scripts/config/webpack.config');
const TerserPlugin = require("terser-webpack-plugin");

module.exports = {
	...defaultConfig,
	plugins: [
		...defaultConfig.plugins,
		new BannerPlugin({
			banner: '<?php /*\n' +
				' * © Copyright Feel Created Ltd 2024. All Rights Reserved.\n' +
				' * This code remains the property of Feel Created Ltd and is strictly not available for redistribution or use in other projects as per our terms of business, agreed upon when starting working with us.\n' +
				' * Any redistribution or reuse in other projects not completed by Feel Created may result in legal action being taken against any offending parties.\n' +
				' */ ?>\n',
		}),
	],
	
	optimization: {
		...defaultConfig.optimization,
		minimizer: [
			new TerserPlugin({
				terserOptions: {
					output: {
						comments: true,
					},
				},
			}),
		],
	},
};