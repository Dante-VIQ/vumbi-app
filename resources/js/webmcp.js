/**
 * Expose a read-only trip search tool to browsers that implement WebMCP.
 * The tool uses the site's existing, public package-search endpoint and is
 * intentionally unavailable on browsers without navigator.modelContext.
 */
function registerWebMcpTools() {
    const modelContext = globalThis.navigator?.modelContext;

    if (!modelContext || typeof modelContext.registerTool !== 'function') {
        return;
    }

    const tool = {
        name: 'search_vumbi_trip_packages',
        description: 'Search Vumbi Ventures’ active partner trip packages by destination or location. Returns package titles, locations, listed prices in Kenyan shillings (KES), and links to package details. This tool does not book trips or submit enquiries.',
        inputSchema: {
            type: 'object',
            properties: {
                query: {
                    type: 'string',
                    description: 'Destination or location to search for, such as Maasai Mara, Nakuru, or Diani Beach.',
                    minLength: 2,
                    maxLength: 100,
                },
            },
            required: ['query'],
            additionalProperties: false,
        },
        execute: async ({ query } = {}) => {
            if (typeof query !== 'string' || query.trim().length < 2 || query.trim().length > 100) {
                throw new Error('Provide a destination query between 2 and 100 characters.');
            }

            const endpoint = new URL('/api/packages/search', window.location.origin);
            endpoint.searchParams.set('q', query.trim());

            const response = await fetch(endpoint, {
                method: 'GET',
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });

            if (!response.ok) {
                throw new Error('Trip search is temporarily unavailable. Please try again.');
            }

            const packages = await response.json();
            if (!Array.isArray(packages)) {
                throw new Error('Trip search returned an unexpected response.');
            }

            return packages.map((trip) => ({
                title: trip.title,
                location: trip.location,
                priceKES: trip.price,
                url: trip.slug ? new URL(`/tours/${encodeURIComponent(trip.slug)}`, window.location.origin).href : null,
            }));
        },
    };

    try {
        Promise.resolve(modelContext.registerTool(tool)).catch((error) => {
            console.warn('Unable to register the Vumbi trip search WebMCP tool.', error);
        });
    } catch (error) {
        // WebMCP is experimental; do not prevent the rest of the site from loading.
        console.warn('Unable to register the Vumbi trip search WebMCP tool.', error);
    }
}

registerWebMcpTools();
