import { useState } from "react";

export default function useLocalStorage(key, initialValue) {

  const stored = localStorage.getItem(key);

  let parsed;

  try {
    parsed = stored ? JSON.parse(stored) : initialValue;
  } catch (error) {
    parsed = initialValue;
  }

  const [value, setValue] = useState(parsed);

  const updateLocalStorage = (newValue) => {
    setValue(newValue);
    localStorage.setItem(key, JSON.stringify(newValue));
  };

  return [value, updateLocalStorage];
}