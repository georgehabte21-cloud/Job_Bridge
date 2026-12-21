export function getApiData(response) {
  return response?.data?.data ?? response?.data ?? null;
}

export function getApiList(response) {
  const result = getApiData(response);

  if (Array.isArray(result)) {
    return result;
  }

  // Laravel paginator inside a data wrapper
  if (Array.isArray(result?.data)) {
    return result.data;
  }

  return [];
}

export function getErrorMessage(error, fallback = "Something went wrong.") {
  const errors = error.response?.data?.errors;

  if (errors) {
    return Object.values(errors).flat().join(" ");
  }

  return error.response?.data?.message || fallback;
}
