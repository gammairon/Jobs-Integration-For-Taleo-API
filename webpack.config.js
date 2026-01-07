const path = require('path');
const fs = require('fs');
const MiniCssExtractPlugin = require('mini-css-extract-plugin');
const DependencyExtractionWebpackPlugin = require('@wordpress/dependency-extraction-webpack-plugin');


const isProduction = process.env.NODE_ENV === 'production';

// Entries
const blocksDir = path.resolve(__dirname, 'js/blocks');
const blocks = fs.readdirSync(blocksDir).filter((name) =>
    fs.existsSync(path.join(blocksDir, name, 'src'))
);

const entry = {
    admin: path.resolve(__dirname, 'js/admin/src/admin.js')
};

blocks.forEach((blockName) => {
    const srcDir = path.join(blocksDir, blockName, 'src');

    if (fs.existsSync(path.join(srcDir, 'index.js'))) {
        entry[`${blockName}--editor`] = path.join(srcDir, 'index.js');
    }
    if (fs.existsSync(path.join(srcDir, 'frontend.js'))) {
        entry[`${blockName}--frontend`] = path.join(srcDir, 'frontend.js');
    }
});


function resolveOutputPath(chunkOrName, ext) {
    const name = typeof chunkOrName === 'string' ? chunkOrName : chunkOrName?.name;

    if (name === 'admin'){
        return `../admin/build/admin.${ext}`
    }
    const [blockName, target] = name.split('--');

    return `${blockName}/build/${target}.${ext}`;
}


module.exports = {
    mode: isProduction ? 'production' : 'development',

    entry,

    output: {
        path: blocksDir,
        filename: (pathData) => resolveOutputPath(pathData.chunk, 'js'),
        clean: false,
    },

    module: {
        rules: [
            {
                test: /\.s[ac]ss$/i,
                use: [
                    MiniCssExtractPlugin.loader,
                    {
                        loader: "css-loader",
                        options: {
                            sourceMap: !isProduction,
                        },
                    },
                    {
                        loader: "sass-loader",
                        options: {
                            sourceMap: !isProduction,
                            api: "modern",
                            implementation: require("sass"), // dart-sass
                        },
                    },
                ],
            },
            {
                test: /\.js$/,
                exclude: /node_modules/,
                use: {
                    loader: 'babel-loader',
                    options: {
                        presets: [
                            ['@babel/preset-env', { targets: "defaults" }],
                            ['@babel/preset-react', { runtime: 'automatic' }]
                        ]
                    }
                }
            },
        ],
    },

    plugins: [
        new MiniCssExtractPlugin({
            filename: (pathData) => resolveOutputPath(pathData.chunk, 'css'),
        }),

        new DependencyExtractionWebpackPlugin({
            outputFilename: (pathData) => resolveOutputPath(pathData.chunk , 'asset.php'),
        }),
    ],

    externals: {
        // WordPress для editor файлов
        /*'@wordpress/blocks': ['wp', 'blocks'],
        '@wordpress/element': ['wp', 'element'],
        '@wordpress/components': ['wp', 'components'],
        '@wordpress/block-editor': ['wp', 'blockEditor'],
        '@wordpress/data': ['wp', 'data'],
        '@wordpress/i18n': ['wp', 'i18n'],
        '@wordpress/api-fetch': ['wp', 'apiFetch'],*/

        // React для frontend файлов (будет включен в бандл)
        // 'react': 'React',
        // 'react-dom': 'ReactDOM'
    },

    resolve: {
        alias: {
            '@gamma': path.resolve(__dirname, 'js/')
        },
        extensions: ['.js', '.jsx', '.ts', '.tsx']
    },

    devtool: isProduction ? false : 'source-map'
};
