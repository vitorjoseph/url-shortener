import { useState } from 'react';
import { shortenUrl } from '../api/shortenUrl';

export function useShortCode() {
  const [shortCode, setShortCode] = useState('');
  const [error, setError] = useState('');
  const [isLoading, setIsLoading] = useState(false);

  async function shorten(url: string) {
    setShortCode('');
    setError('');
    setIsLoading(true);

    try {
      setShortCode(await shortenUrl(url));
    } catch (error) {
      setError((error as Error).message);
    } finally {
      setIsLoading(false);
    }
  }

  return { shortCode, error, isLoading, shorten };
}
