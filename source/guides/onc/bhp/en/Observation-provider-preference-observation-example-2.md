# Resource provider-preference-observation-example-2 (Observation)



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "provider-preference-observation-example-2",
  "meta" : {
    "profile" : ["http://hl7.org/fhir/us/core/StructureDefinition/us-core-care-experience-preference"]
  },
  "status" : "final",
  "category" : [{
    "coding" : [{
      "system" : "http://hl7.org/fhir/us/core/CodeSystem/us-core-category",
      "code" : "care-experience-preference",
      "display" : "Care experience preference"
    }],
    "text" : "Care Experience Preference"
  }],
  "code" : {
    "coding" : [{
      "system" : "http://loinc.org",
      "code" : "95541-9",
      "display" : "Care experience preference"
    }],
    "text" : "Care Experience Preference"
  },
  "subject" : {
    "reference" : "Patient/bh-patient-example",
    "display" : "James Wolff"
  },
  "effectiveDateTime" : "2024-02-01",
  "performer" : [{
    "reference" : "Practitioner/pcp-provider-example-1",
    "display" : "Dr. Doc Family"
  }],
  "valueCodeableConcept" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "314433002",
      "display" : "Preference for health professional (finding)"
    }],
    "text" : "Preference for health professional"
  }
}

```
