/**
 * Passage Agent's frontend tools: the browser runs them, on the skipper's device.
 */
export default [{
    name: 'get_boat_position',
    description: "Get the boat's current GPS position (latitude and longitude) from the skipper's device. Use it when the user says \"here\", \"where we are\", \"our position\"…",
    parameters: { type: 'object', properties: {} },
    handler: () => new Promise((resolve, reject) => {
        if (!navigator.geolocation) {
            reject(new Error('Geolocation is not available on this device.'));

            return;
        }
        navigator.geolocation.getCurrentPosition(
            ({ coords }) => resolve({ latitude: coords.latitude, longitude: coords.longitude, accuracyMeters: Math.round(coords.accuracy) }),
            (error) => reject(new Error(`The boat's position is unavailable: ${error.message}`)),
            { timeout: 10000 },
        );
    }),
}];
