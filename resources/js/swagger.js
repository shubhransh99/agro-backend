import SwaggerUIBundle from 'swagger-ui-dist/swagger-ui-bundle.js';
import 'swagger-ui-dist/swagger-ui.css';

const swaggerElement = document.getElementById('swagger-ui');
const specificationUrl = swaggerElement?.dataset.specUrl;

if (!swaggerElement || !specificationUrl) {
    throw new Error('Swagger UI requires a specification URL.');
}

SwaggerUIBundle({
    dom_id: '#swagger-ui',
    url: specificationUrl,
    deepLinking: true,
    displayRequestDuration: true,
    persistAuthorization: false,
    presets: [SwaggerUIBundle.presets.apis],
    plugins: [SwaggerUIBundle.plugins.DownloadUrl],
    validatorUrl: null,
});
