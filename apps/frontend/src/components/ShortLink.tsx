import { CopyButton } from './CopyButton';
import styles from './ShortLink.module.css';

const CODE_LENGTH = 7;

type Props = {
  shortCode: string;
};

export function ShortLink({ shortCode }: Props) {
  const shortUrl = shortCode && `${window.location.origin}/${shortCode}`;
  const characters = [...shortCode.padEnd(CODE_LENGTH)];

  return (
    <output className={styles.result}>
      <a
        className={styles.link}
        href={shortUrl || undefined}
        aria-label={shortUrl || undefined}
        target="_blank"
        rel="noreferrer"
      >
        <span className={styles.host}>{window.location.host}/</span>
        <span className={styles.code}>
          {characters.map((character, index) => (
            <span
              className={styles.character}
              key={`${index}${character}`}
              style={{ animationDelay: `${index * 45}ms` }}
            >
              {character}
            </span>
          ))}
        </span>
      </a>
      {shortUrl && <CopyButton key={shortUrl} text={shortUrl} />}
    </output>
  );
}
