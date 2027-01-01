import { useState, type FormEvent } from 'react';
import styles from './UrlForm.module.css';

type Props = {
  isLoading: boolean;
  shortenedUrl?: string;
  onSubmit: (url: string) => void;
};

export function UrlForm({ isLoading, shortenedUrl, onSubmit }: Props) {
  const [url, setUrl] = useState('');

  function handleSubmit(event: FormEvent) {
    event.preventDefault();
    onSubmit(url);
  }

  return (
    <form className={styles.form} onSubmit={handleSubmit}>
      <label className={styles.label} htmlFor="url">
        Long link
      </label>
      <input
        className={styles.input}
        id="url"
        type="url"
        placeholder="https://"
        maxLength={2048}
        required
        value={url}
        onChange={(event) => setUrl(event.target.value)}
      />
      <button className={styles.button} disabled={isLoading || url === shortenedUrl}>
        Shorten
      </button>
    </form>
  );
}
