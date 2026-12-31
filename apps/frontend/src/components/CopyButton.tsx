import { useState } from 'react';
import styles from './CopyButton.module.css';

type Props = {
  text: string;
};

export function CopyButton({ text }: Props) {
  const [isCopied, setIsCopied] = useState(false);

  async function copy() {
    await navigator.clipboard.writeText(text);
    setIsCopied(true);
  }

  return (
    <button className={isCopied ? styles.copied : styles.copy} type="button" onClick={copy}>
      {isCopied ? 'Copied' : 'Copy'}
    </button>
  );
}
