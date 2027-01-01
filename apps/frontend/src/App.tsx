import styles from './App.module.css';
import { ShortLink } from './components/ShortLink';
import { UrlForm } from './components/UrlForm';
import logo from './favicon.svg';
import { useShortCode } from './hooks/useShortCode';

export function App() {
  const { shortCode, shortenedUrl, error, isLoading, shorten } = useShortCode();

  return (
    <main className={styles.page}>
      <p className={styles.brand}>
        <img src={logo} alt="" />
        encurtei
      </p>

      <h1 className={styles.title}>
        Long link in,
        <br />
        seven characters out.
      </h1>

      <UrlForm isLoading={isLoading} shortenedUrl={shortenedUrl} onSubmit={shorten} />
      {error && (
        <p className={styles.error} role="alert">
          {error}
        </p>
      )}
      <ShortLink shortCode={shortCode} />

      <a className={styles.source} href="https://github.com/vitorjoseph/url-shortener">
        See how it was built
      </a>
    </main>
  );
}
