const API_BASE = '/api/public';

const defaultHeaders = {
    'Accept': 'application/json',
    'Content-Type': 'application/json'
};

// Agencies
export const fetchAgencies = async () => {
    const response = await fetch(`${API_BASE}/agencies`, {
        headers: defaultHeaders
    });
    return response.json();
};

// Articles
export const fetchArticles = async () => {
    const response = await fetch(`${API_BASE}/articles?is_published=1`, {
        headers: defaultHeaders
    });
    return response.json();
};

export const fetchArticle = async (id) => {
    const response = await fetch(`${API_BASE}/articles/${id}`, {
        headers: defaultHeaders
    });
    return response.json();
};
