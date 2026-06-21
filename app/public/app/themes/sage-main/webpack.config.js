const path = require('path');

module.exports = {
    entry: './resources/js/app.js',  // Fișierul tău principal
    output: {
        path: path.resolve(__dirname, 'dist'),
        filename: 'bundle.js',
        clean: true  // Șterge dist/ la build
    },
    module: {
        rules: [
            {
                test: /\.css$/,
                use: ['style-loader', 'css-loader']
            }
        ]
    },
    mode: 'production'  // Sau 'development'
};
