const errorMessages: Record<number, string> = {
  422: 'This link is not valid. Check it and try again.',
  429: 'Too many links in a short time. Wait a minute and try again.',
};

export async function shortenUrl(url: string): Promise<string> {
  const response = await fetch('/api/urls', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    body: JSON.stringify({ url }),
  }).catch(() => null);

  if (!response?.ok) {
    throw new Error(
      errorMessages[response?.status ?? 0] ?? 'The link was not created. Try again in a moment.',
    );
  }

  const data = await response.json();

  return data.short_code;
}
