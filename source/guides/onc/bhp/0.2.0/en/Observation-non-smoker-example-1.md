# Resource non-smoker-example-1 (Observation)



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "non-smoker-example-1",
  "meta" : {
    "profile" : ["http://hl7.org/fhir/us/core/StructureDefinition/us-core-smokingstatus|6.1.0"]
  },
  "status" : "final",
  "category" : [{
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/observation-category",
      "code" : "social-history",
      "display" : "Social History"
    }],
    "text" : "Social History"
  }],
  "code" : {
    "coding" : [{
      "system" : "http://loinc.org",
      "code" : "72166-2",
      "display" : "Tobacco smoking status"
    }],
    "text" : "Tobacco smoking status"
  },
  "subject" : {
    "reference" : "Patient/bh-patient-example",
    "display" : "James Wolff"
  },
  "effectiveDateTime" : "2024-02-01T16:27:04Z",
  "performer" : [{
    "reference" : "Practitioner/pcp-provider-example-1",
    "display" : "Dr. Doc Family"
  }],
  "valueCodeableConcept" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "8392000",
      "display" : "Non-smoker (finding)"
    }]
  }
}

```
