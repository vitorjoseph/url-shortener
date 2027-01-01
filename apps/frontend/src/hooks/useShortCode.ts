import { useState } from 'react';
import { shortenUrl } from '../api/shortenUrl';

export function useShortCode() {
  const [shortCode, setShortCode] = useState('');
  const [shortenedUrl, setShortenedUrl] = useState<string>();
  const [error, setError] = useState('');
  const [isLoading, setIsLoading] = useState(false);

  async function shorten(url: string) {
    setShortCode('');
    setShortenedUrl(undefined);
    setError('');
    setIsLoading(true);

    try {
      setShortCode(await shortenUrl(url));
      setShortenedUrl(url);
    } catch (error) {
      setError((error as Error).message);
    } finally {
      setIsLoading(false);
    }
  }

  return { shortCode, shortenedUrl, error, isLoading, shorten };
}
