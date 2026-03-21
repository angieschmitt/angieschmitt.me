const MiniCssExtractPlugin = require('mini-css-extract-plugin');
const path = require("node:path");

module.exports = {
    mode: 'none',
    watch: true,
    watchOptions: {
        aggregateTimeout: 200,
        poll: 1000,
    },
    output: {
        path: path.resolve(__dirname, "assets/dist"),
        assetModuleFilename: 'js/[hash][ext][query]',
        clean: true,
    },
    entry: {
        main: [ "./assets/scripts/main.js", "./assets/styles/styles.scss"],
        portfolio: [ "./assets/scripts/pages/portfolio.js", "./assets/styles/pages/portfolio.scss" ],
        projects: [ "./assets/scripts/pages/projects.js", "./assets/styles/pages/projects.scss" ],
    },
    module: {  
        rules: [
            {
                test: /\.(png|jpe?g|gif)$/i,
                type: 'asset/resource',
                generator: {
                    filename: 'images/[name][ext][query]',
                },
            },
            {
                test: /\.s[ac]ss$/i,
                use: [
                    {
                        loader: MiniCssExtractPlugin.loader,
                    },
                    {
                        loader: 'css-loader',
                    },
                    {
                        loader: 'sass-loader',
                    },
                ],
            },
        ],
    },
    plugins: [
        new MiniCssExtractPlugin({
            filename: 'css/[name].min.css', // Determines the name of the output CSS file(s)
        }),
    ],
};